<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?int $navigationSort = 0;

    protected string $view = 'filament.pages.manage-site-settings';

    /**
     * @var array<string, mixed>
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::current()->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identity')
                    ->description('Your name, role, and the files used across the site.')
                    ->components([
                        Grid::make(2)->components([
                            TextInput::make('name')->required(),
                            TextInput::make('role')->required(),
                        ]),
                        FileUpload::make('avatar_path')
                            ->label('Avatar photo')
                            ->image()
                            ->disk('public')
                            ->directory('site')
                            ->helperText('Your CV, cover letter, and certificates live under Documents.'),
                    ]),

                Section::make('Navbar')
                    ->description('The floating nav bar at the top of the site.')
                    ->components([
                        Grid::make(2)->components([
                            TextInput::make('nav_brand')
                                ->label('Brand text')
                                ->required()
                                ->helperText('e.g. "Agoy.id" — the last "." is shown in the accent color automatically.'),
                            TextInput::make('nav_cta_label')
                                ->label('CTA button text')
                                ->required(),
                        ]),
                        Grid::make(3)->components([
                            TextInput::make('nav_link_about')
                                ->label('Menu: About')
                                ->required(),
                            TextInput::make('nav_link_experience')
                                ->label('Menu: Experience')
                                ->required(),
                            TextInput::make('nav_link_skills')
                                ->label('Menu: Skills')
                                ->required(),
                            TextInput::make('nav_link_projects')
                                ->label('Menu: Projects')
                                ->required(),
                            TextInput::make('nav_link_building')
                                ->label('Menu: Building')
                                ->required(),
                            TextInput::make('nav_link_contact')
                                ->label('Menu: Contact')
                                ->required(),
                        ]),
                    ]),

                Section::make('Hero section')
                    ->components([
                        TextInput::make('hero_eyebrow')
                            ->label('Eyebrow text')
                            ->required()
                            ->helperText('Small pill above the headline, e.g. "Available for select projects".'),
                        Grid::make(3)->components([
                            TextInput::make('hero_title_line_1')->label('Headline — line 1')->required(),
                            TextInput::make('hero_title_line_2')->label('Headline — line 2')->required(),
                            TextInput::make('hero_title_highlight')->label('Headline — highlighted word')->required(),
                        ]),
                        Textarea::make('hero_lead')
                            ->label('Intro paragraph')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Stats')
                    ->description('Drives both the hero stat row and the About section stat cards.')
                    ->components([
                        Grid::make(4)->components([
                            TextInput::make('years_count')->label('Years experience')->numeric()->required(),
                            TextInput::make('projects_count')->label('Projects completed')->numeric()->required(),
                            TextInput::make('tech_count')->label('Tech in daily use')->numeric()->required(),
                            TextInput::make('commitment_percent')->label('Commitment %')->numeric()->minValue(0)->maxValue(100)->required(),
                        ]),
                    ]),

                Section::make('About')
                    ->components([
                        Textarea::make('about_paragraph_1')->required()->columnSpanFull(),
                        Textarea::make('about_paragraph_2')->required()->columnSpanFull(),
                        Textarea::make('about_philosophy_quote')->required()->columnSpanFull(),
                        TagsInput::make('about_soft_skills')
                            ->label('Soft skills')
                            ->helperText('Press enter after each skill, e.g. Analytical Thinking, Problem Solving.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Profile card')
                    ->components([
                        TextInput::make('profile_quote')
                            ->label('Quote shown on the profile card')
                            ->required(),
                    ]),

                Section::make('Contact & socials')
                    ->components([
                        Grid::make(2)->components([
                            TextInput::make('email')->email(),
                            TextInput::make('github_url')->label('GitHub URL')->url(),
                            TextInput::make('instagram_url')->label('Instagram URL')->url(),
                            TextInput::make('linkedin_url')->label('LinkedIn URL')->url(),
                        ]),
                    ]),

                Section::make('Footer')
                    ->components([
                        TextInput::make('footer_quote')->required(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        SiteSetting::current()->update($this->form->getState());

        Notification::make()
            ->title('Settings saved')
            ->success()
            ->send();
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->action('save')
                ->keyBindings(['mod+s']),
        ];
    }
}
