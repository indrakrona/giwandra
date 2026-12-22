<?php

namespace App\Cms;

use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;

/**
 * The page builder. Each block type has a form here and a Blade view in
 * resources/views/blocks/{type}.blade.php that draws it with the design system.
 */
class Blocks
{
    public static function builder(string $name = 'blocks'): Builder
    {
        return Builder::make($name)
            ->label('Page sections')
            ->blocks(static::all())
            ->collapsible()
            ->collapsed()
            ->cloneable()
            ->reorderableWithButtons()
            ->blockNumbers(false)
            ->blockPreviews(false)
            ->addActionLabel('Add a section')
            ->columnSpanFull();
    }

    private static function heading(): array
    {
        return [
            Grid::make(2)->schema([
                TextInput::make('eyebrow')->label('Eyebrow (small label)')->maxLength(80),
                TextInput::make('title')->label('Heading')->maxLength(200),
            ]),
        ];
    }

    private static function background(): Select
    {
        return Select::make('background')->options(['light' => 'Ivory', 'raised' => 'White', 'navy' => 'Navy'])->default('light')->native(false);
    }

    private static function link(): Grid
    {
        return Grid::make(2)->schema([
            TextInput::make('link_label')->label('Link text'),
            TextInput::make('link_url')->label('Link URL')->placeholder('/approach'),
        ]);
    }

    public static function all(): array
    {
        return [
            Block::make('hero')->label('Hero with photo')->icon('heroicon-o-photo')->schema([
                ...static::heading(),
                Textarea::make('lead')->rows(3),
                MediaPicker::make('image', 'Background photo'),
                Grid::make(2)->schema([
                    TextInput::make('primary_label')->label('Main button text'),
                    TextInput::make('primary_url')->label('Main button URL'),
                    TextInput::make('secondary_label')->label('Second button text'),
                    TextInput::make('secondary_url')->label('Second button URL'),
                ]),
            ]),

            Block::make('page_header')->label('Page header (navy with Ridgeline)')->icon('heroicon-o-bars-3-bottom-left')->schema([
                ...static::heading(),
                Textarea::make('lead')->rows(3),
            ]),

            Block::make('intro_stats')->label('Intro with key figures')->icon('heroicon-o-chart-bar')->schema([
                ...static::heading(),
                Textarea::make('body')->rows(4),
                Repeater::make('stats')->schema([
                    TextInput::make('figure')->required()->maxLength(20),
                    TextInput::make('label')->required()->maxLength(80),
                ])->columns(2)->defaultItems(4)->reorderable()->addActionLabel('Add a figure'),
            ]),

            Block::make('features')->label('Feature cards with icons')->icon('heroicon-o-squares-2x2')->schema([
                ...static::heading(),
                Textarea::make('lead')->rows(2),
                Grid::make(2)->schema([
                    Select::make('columns')->options([2 => '2 columns', 3 => '3 columns', 4 => '4 columns', 5 => '5 columns'])->default(3)->native(false),
                    static::background(),
                ]),
                Repeater::make('items')->label('Cards')->schema([
                    Select::make('icon')->options(fn () => Icons::options())->searchable()->native(false),
                    TextInput::make('title')->required(),
                    Textarea::make('text')->rows(2),
                    Textarea::make('bullets')->label('Bullet points (one per line, optional)')->rows(3),
                ])->columns(2)->collapsible()->itemLabel(fn (array $state): ?string => $state['title'] ?? null)->addActionLabel('Add a card'),
                static::link(),
            ]),

            Block::make('split')->label('Image and text')->icon('heroicon-o-view-columns')->schema([
                ...static::heading(),
                Textarea::make('body')->label('Text (blank line = new paragraph)')->rows(5),
                Textarea::make('bullets')->label('Bullet points (one per line, optional)')->rows(3),
                Repeater::make('items')->label('Titled paragraphs (optional)')->schema([
                    TextInput::make('title')->required(),
                    Textarea::make('text')->rows(2),
                ])->columns(2)->collapsible()->defaultItems(0)->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                Grid::make(3)->schema([
                    MediaPicker::make('image'),
                    TextInput::make('image_alt')->label('Image description'),
                    Select::make('ratio')->label('Image shape')->options(['4 / 5' => 'Portrait', '4 / 3' => 'Landscape', '1 / 1' => 'Square'])->default('4 / 3')->native(false),
                    Select::make('image_side')->options(['left' => 'Image left', 'right' => 'Image right'])->default('left')->native(false),
                    static::background(),
                ]),
                static::link(),
            ]),

            Block::make('story')->label('Numbered columns')->icon('heroicon-o-queue-list')->schema([
                ...static::heading(),
                Repeater::make('items')->schema([
                    TextInput::make('title')->required(),
                    Textarea::make('text')->rows(3),
                ])->collapsible()->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                static::background(),
            ]),

            Block::make('statements')->label('Large statements (mission, vision)')->icon('heroicon-o-chat-bubble-bottom-center-text')->schema([
                Repeater::make('items')->schema([
                    TextInput::make('label')->required(),
                    Textarea::make('text')->rows(3)->required(),
                ])->columns(2)->maxItems(3),
                static::background(),
            ]),

            Block::make('split_list')->label('Heading with a list')->icon('heroicon-o-list-bullet')->schema([
                ...static::heading(),
                Textarea::make('body')->rows(3),
                Select::make('style')->options(['stack' => 'Titled items', 'table' => 'Two-column table'])->default('stack')->native(false),
                Repeater::make('items')->schema([
                    TextInput::make('title')->required(),
                    Textarea::make('text')->rows(2),
                ])->columns(2)->collapsible()->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                static::background(),
            ]),

            Block::make('steps')->label('Process steps')->icon('heroicon-o-arrow-long-right')->schema([
                ...static::heading(),
                Repeater::make('items')->schema([
                    TextInput::make('title')->required(),
                    Textarea::make('text')->rows(2),
                ])->columns(2)->maxItems(6)->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                static::background(),
            ]),

            Block::make('team')->label('People')->icon('heroicon-o-user-group')->schema([
                ...static::heading(),
                Repeater::make('people')->schema([
                    TextInput::make('name')->required(),
                    TextInput::make('role'),
                    MediaPicker::make('photo', 'Portrait'),
                    Textarea::make('bio')->rows(3)->columnSpanFull(),
                    Repeater::make('highlights')->label('Highlights (up to 3)')->schema([
                        TextInput::make('value')->label('Figure or name')->required()->maxLength(24),
                        TextInput::make('label')->label('What it means')->required()->maxLength(60),
                    ])->columns(2)->maxItems(3)->defaultItems(0)->columnSpanFull(),
                ])->columns(2)->collapsible()->itemLabel(fn (array $state): ?string => $state['name'] ?? null),
            ]),

            Block::make('pills')->label('Numbered tags (e.g. SDGs)')->icon('heroicon-o-tag')->schema([
                ...static::heading(),
                Textarea::make('body')->rows(2),
                Repeater::make('items')->schema([
                    TextInput::make('number')->maxLength(6),
                    TextInput::make('label')->required(),
                ])->columns(2),
                static::background(),
            ]),

            Block::make('portfolio_grid')->label('Portfolio companies')->icon('heroicon-o-briefcase')->schema([
                ...static::heading(),
                Grid::make(2)->schema([
                    TextInput::make('limit')->numeric()->default(6)->helperText('0 shows all, with a sector filter'),
                    TextInput::make('link_label')->label('Link text')->default('See the full portfolio'),
                ]),
            ]),

            Block::make('insights_grid')->label('Latest insights')->icon('heroicon-o-newspaper')->schema([
                ...static::heading(),
                TextInput::make('limit')->numeric()->default(3),
            ]),

            Block::make('rich_text')->label('Rich text')->icon('heroicon-o-document-text')->schema([
                ...static::heading(),
                RichEditor::make('content')->toolbarButtons([
                    ['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList', 'blockquote'], ['table'], ['undo', 'redo'],
                ])->columnSpanFull(),
                Select::make('width')->options(['narrow' => 'Reading width', 'wide' => 'Full width'])->default('narrow')->native(false),
            ]),

            Block::make('faq')->label('Questions and answers')->icon('heroicon-o-question-mark-circle')->schema([
                ...static::heading(),
                Repeater::make('items')->schema([
                    TextInput::make('question')->required(),
                    Textarea::make('answer')->rows(3)->required(),
                ])->collapsible()->itemLabel(fn (array $state): ?string => $state['question'] ?? null),
                static::background(),
            ]),

            Block::make('contact_form')->label('Contact details and form')->icon('heroicon-o-envelope')->schema([
                MediaPicker::make('image', 'Photo under the contact details'),
                TextInput::make('success')->label('Message after sending')->default('Thank you. Your message has reached us and we will be in touch soon.'),
            ]),

            Block::make('spotlight')->label('Spotlight with key figures')->icon('heroicon-o-light-bulb')->schema([
                ...static::heading(),
                Textarea::make('body')->rows(4),
                Repeater::make('stats')->label('Key figures (shown in a navy panel)')->schema([
                    TextInput::make('figure')->required()->maxLength(20),
                    TextInput::make('label')->required()->maxLength(120),
                ])->columns(2)->maxItems(4),
                TextInput::make('note')->label('Small note under the figures (e.g. sources)'),
                Grid::make(2)->schema([
                    TextInput::make('primary_label')->label('Main button text'),
                    TextInput::make('primary_url')->label('Main button URL'),
                    TextInput::make('secondary_label')->label('Second button text'),
                    TextInput::make('secondary_url')->label('Second button URL'),
                ]),
                Select::make('background')->options(['light' => 'Ivory', 'raised' => 'White'])->default('raised')->native(false),
            ]),

            Block::make('cta')->label('Call to action (navy band)')->icon('heroicon-o-megaphone')->schema([
                TextInput::make('title')->required(),
                Textarea::make('text')->rows(2),
                Grid::make(2)->schema([
                    TextInput::make('button_label')->default('Start a conversation'),
                    TextInput::make('button_url')->default('/contact'),
                ]),
            ]),
        ];
    }
}
