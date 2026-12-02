<?php

namespace App\Filament\Pages\Auth;

use App\Models\Business;
use App\Models\User;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use LogicException;
use Override;

class RegisterBusiness extends BaseRegister
{
    #[Override]
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Business')
                        ->description('Tell us about your business')
                        ->columns(3)
                        ->icon(Heroicon::BuildingOffice2)
                        ->schema([
                            FileUpload::make('business.logo')
                                ->disk('public')
                                ->directory('company_logos')
                                ->maxSize(5120) // max size of file
                                ->avatar()
                                ->image(),

                            TextInput::make('business.name')
                                ->required()
                                ->maxLength(255)
                                ->autocomplete(false)
                                ->placeholder('StockLedger Company')
                                ->helperText('Your business/company name')
                                ->columnSpan([
                                    'sm' => 'full',
                                    'md' => 2,
                                ]),

                            TextInput::make('business.email')
                                ->required()
                                ->email()
                                ->maxLength(255)
                                ->autocomplete(false)
                                ->placeholder('stockledger@domain.com')
                                ->helperText('Company/Business Email')
                                ->columnSpan([
                                    'sm' => 'full',
                                    'md' => 2,
                                ]),

                            Select::make('business.currency')
                                ->required()
                                ->options([
                                    'PHP' => 'php',
                                    'USD' => 'usd',
                                ])
                                ->default('PHP')
                                ->helperText('Currency you want use'),

                            Select::make('business.country_code')
                                ->required()
                                ->options([
                                    'PH' => '+63',
                                ])
                                ->default('PH')
                                ->searchable(),

                            TextInput::make('business.phone')
                                ->required()
                                ->label('Phone Number')
                                ->placeholder('9123456701')
                                ->maxLength(100)

                                ->columnSpan([
                                    'sm' => 'full',
                                    'md' => 2,
                                ]),

                            TextInput::make('business.street')
                                ->maxLength(255)
                                ->columnSpan([
                                    'sm' => 'full',
                                    'md' => 2,
                                ]),

                            TextInput::make('business.house_number')
                                ->maxLength(100),

                            TextInput::make('business.apartment')
                                ->label('Apartment, suite (optional)')
                                ->columnSpanFull(),

                            TextInput::make('business.city')
                                ->maxLength(100),

                            TextInput::make('business.state')
                                ->helperText('State/Province/Region')
                                ->columnSpan([
                                    'sm' => 'full',
                                    'md' => 2,
                                ]),

                            TextInput::make('business.country')
                                ->maxLength(255)
                                ->columnSpan([
                                    'sm' => 'full',
                                    'md' => 2,
                                ]),

                            TextInput::make('business.zip_code'),

                        ]),

                    Step::make('Account')
                        ->description('Create your account')
                        ->icon(Heroicon::User)
                        ->schema([
                            $this->getNameFormComponent(),
                            $this->getEmailFormComponent(),
                            $this->getPasswordFormComponent(),
                            $this->getPasswordConfirmationFormComponent(),
                        ]),
                ])
                    ->submitAction(new HtmlString(Blade::render(<<<'BLADE'
                <x-filament::button type='submit' size='sm'>
                    Create account
                </x-filament::button>
            BLADE))),
            ]);
    }

    protected function getFormActions(): array
    {
        return [];
    }

    public function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name);

        return Business::where('slug', $slug)->exists()
            ? $slug.'-'.Str::lower(Str::random(5))
            : $slug;
    }

    protected function handleRegistration(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $phone = $data['business']['country_code'].$data['business']['phone'];

            $address = collect([
                $data['business']['house_number'] ?? null,
                $data['business']['street'] ?? null,
                $data['business']['apartment'] ?? null,
                $data['business']['city'] ?? null,
                $data['business']['state'] ?? null,
                $data['business']['country'] ?? null,
                $data['business']['zip_code'] ?? null,
            ])
                ->filter(fn ($value) => filled($value))
                ->implode(' ');

            $business = Business::create([
                'name' => $data['business']['name'],
                'slug' => $this->uniqueSlug($data['business']['name']),
                'email' => $data['business']['email'],
                'phone' => $phone,
                'address' => $address,
                'currency' => $data['business']['currency'],
                'logo' => $data['business']['logo'],
            ]);

            $user = $this->getUserModel()::create([
                'business_id' => $business->getKey(),
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            if (! $user instanceof User) {
                throw new LogicException('Business registration must create an application user.');
            }

            $user->assignBusinessOwnerRole();

            return $user;
        });
    }
}
