<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CvResource\Pages;
use App\Models\Cv;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;


class CvResource extends Resource
{
    protected static ?string $model = Cv::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Data CV';
    protected static ?string $modelLabel = 'CV';

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Tabs::make('CV')->tabs([

                // TAB 1: DATA PRIBADI
                Forms\Components\Tabs\Tab::make('Data Pribadi')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Forms\Components\FileUpload::make('photo')
                            ->label('Foto Profil')
                            ->image()
                            ->directory('cv-photos')
                            ->imageEditor()
                            ->circleCropper()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('full_name')
                            ->label('Nama Lengkap')
                            ->required(),
                        Forms\Components\TextInput::make('job_title')
                            ->label('Posisi / Jabatan'),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required(),
                        Forms\Components\TextInput::make('phone')
                            ->label('No. Telepon'),
                        Forms\Components\DatePicker::make('birth_date')
                            ->label('Tanggal Lahir'),
                        Forms\Components\Select::make('gender')
                            ->label('Jenis Kelamin')
                            ->options(['male' => 'Laki-laki', 'female' => 'Perempuan']),
                        Forms\Components\TextInput::make('address')
                            ->label('Alamat')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('city')
                            ->label('Kota'),
                        Forms\Components\TextInput::make('country')
                            ->label('Negara')
                            ->default('Indonesia'),
                        Forms\Components\Textarea::make('summary')
                            ->label('Ringkasan Profil')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])->columns(2),

                // TAB 2: SOCIAL MEDIA
                Forms\Components\Tabs\Tab::make('Social & Web')
                    ->icon('heroicon-o-globe-alt')
                    ->schema([
                        Forms\Components\TextInput::make('website')
                            ->label('Website')
                            ->url()
                            ->prefix('https://'),
                        Forms\Components\TextInput::make('linkedin')
                            ->label('LinkedIn URL')
                            ->url()
                            ->prefix('https://'),
                        Forms\Components\TextInput::make('github')
                            ->label('GitHub URL')
                            ->url()
                            ->prefix('https://'),
                    ])->columns(2),

                // TAB 3: PENGALAMAN KERJA
                Forms\Components\Tabs\Tab::make('Pengalaman')
                    ->icon('heroicon-o-briefcase')
                    ->schema([
                        Forms\Components\Repeater::make('experiences')
                            ->relationship()
                            ->label('Pengalaman Kerja')
                            ->schema([
                                Forms\Components\TextInput::make('company')
                                    ->label('Perusahaan')->required(),
                                Forms\Components\TextInput::make('position')
                                    ->label('Posisi')->required(),
                                Forms\Components\TextInput::make('location')
                                    ->label('Lokasi'),
                                Forms\Components\Select::make('employment_type')
                                    ->label('Tipe Pekerjaan')
                                    ->options([
                                        'full-time'  => 'Full-time',
                                        'part-time'  => 'Part-time',
                                        'freelance'  => 'Freelance',
                                        'internship' => 'Magang',
                                        'contract'   => 'Kontrak',
                                    ]),
                                Forms\Components\DatePicker::make('start_date')
                                    ->label('Mulai')->required(),
                                Forms\Components\DatePicker::make('end_date')
                                    ->label('Selesai')
                                    ->hidden(fn ($get) => $get('is_current')),
                                Forms\Components\Toggle::make('is_current')
                                    ->label('Masih bekerja di sini')
                                    ->reactive(),
                                Forms\Components\RichEditor::make('description')
                                    ->label('Deskripsi')
                                    ->columnSpanFull(),
                            ])->columns(2)->collapsible()->orderColumn('order'),
                    ]),

                // TAB 4: PENDIDIKAN
                Forms\Components\Tabs\Tab::make('Pendidikan')
                    ->icon('heroicon-o-academic-cap')
                    ->schema([
                        Forms\Components\Repeater::make('educations')
                            ->relationship()
                            ->label('Riwayat Pendidikan')
                            ->schema([
                                Forms\Components\TextInput::make('institution')
                                    ->label('Institusi')->required(),
                                Forms\Components\Select::make('degree')
                                    ->label('Jenjang')
                                    ->options([
                                        'SD'    => 'SD',
                                        'SMP'   => 'SMP',
                                        'SMA'   => 'SMA/SMK',
                                        'D3'    => 'D3',
                                        'S1'    => 'S1',
                                        'S2'    => 'S2',
                                        'S3'    => 'S3',
                                    ]),
                                Forms\Components\TextInput::make('field_of_study')
                                    ->label('Jurusan'),
                                Forms\Components\TextInput::make('location')
                                    ->label('Lokasi'),
                                Forms\Components\DatePicker::make('start_date')
                                    ->label('Mulai')->required(),
                                Forms\Components\DatePicker::make('end_date')
                                    ->label('Selesai')
                                    ->hidden(fn ($get) => $get('is_current')),
                                Forms\Components\Toggle::make('is_current')
                                    ->label('Masih bersekolah')
                                    ->reactive(),
                                Forms\Components\TextInput::make('gpa')
                                    ->label('IPK / Nilai')
                                    ->numeric()
                                    ->step(0.01)
                                    ->minValue(0)
                                    ->maxValue(4),
                                Forms\Components\Textarea::make('description')
                                    ->label('Keterangan')
                                    ->columnSpanFull(),
                            ])->columns(2)->collapsible()->orderColumn('order'),
                    ]),

                // TAB 5: SKILLS
                Forms\Components\Tabs\Tab::make('Skills')
                    ->icon('heroicon-o-wrench-screwdriver')
                    ->schema([
                        Forms\Components\Repeater::make('skills')
                            ->relationship()
                            ->label('Keahlian')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nama Skill')->required(),
                                Forms\Components\TextInput::make('category')
                                    ->label('Kategori')
                                    ->placeholder('Technical, Soft Skill, dll'),
                                Forms\Components\Select::make('level')
                                    ->label('Level')
                                    ->options([
                                        'beginner'     => 'Pemula',
                                        'elementary'   => 'Dasar',
                                        'intermediate' => 'Menengah',
                                        'advanced'     => 'Mahir',
                                        'expert'       => 'Ahli',
                                    ])->default('intermediate'),
                                Forms\Components\TextInput::make('level_percentage')
                                    ->label('Persentase (%)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->default(50),
                            ])->columns(2)->collapsible()->orderColumn('order'),
                    ]),

                // TAB 6: BAHASA
                Forms\Components\Tabs\Tab::make('Bahasa')
                    ->icon('heroicon-o-language')
                    ->schema([
                        Forms\Components\Repeater::make('languages')
                            ->relationship()
                            ->label('Kemampuan Bahasa')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Bahasa')->required(),
                                Forms\Components\Select::make('proficiency')
                                    ->label('Kemampuan')
                                    ->options([
                                        'native'       => 'Bahasa Ibu',
                                        'fluent'       => 'Fasih',
                                        'advanced'     => 'Mahir',
                                        'intermediate' => 'Menengah',
                                        'basic'        => 'Dasar',
                                    ])->default('intermediate'),
                            ])->columns(2)->collapsible()->orderColumn('order'),
                    ]),

                // TAB 7: SERTIFIKAT
                Forms\Components\Tabs\Tab::make('Sertifikat')
                    ->icon('heroicon-o-trophy')
                    ->schema([
                        Forms\Components\Repeater::make('certificates')
                            ->relationship()
                            ->label('Sertifikat & Penghargaan')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nama Sertifikat')->required(),
                                Forms\Components\TextInput::make('issuer')
                                    ->label('Penerbit'),
                                Forms\Components\DatePicker::make('issue_date')
                                    ->label('Tanggal Terbit'),
                                Forms\Components\DatePicker::make('expiry_date')
                                    ->label('Berlaku Sampai')
                                    ->hidden(fn ($get) => $get('no_expiry')),
                                Forms\Components\Toggle::make('no_expiry')
                                    ->label('Tidak ada kadaluarsa')
                                    ->reactive(),
                                Forms\Components\TextInput::make('credential_id')
                                    ->label('ID Sertifikat'),
                                Forms\Components\TextInput::make('credential_url')
                                    ->label('Link Verifikasi')
                                    ->url(),
                            ])->columns(2)->collapsible()->orderColumn('order'),
                    ]),

                // TAB 8: TAMPILAN
                Forms\Components\Tabs\Tab::make('Tampilan')
                    ->icon('heroicon-o-paint-brush')
                    ->schema([
                        Forms\Components\Select::make('template')
                            ->label('Template CV')
                            ->options([
                                'modern'  => 'Modern',
                                'classic' => 'Classic',
                                'minimal' => 'Minimal',
                            ])->default('modern'),
                        Forms\Components\ColorPicker::make('color_accent')
                            ->label('Warna Aksen')
                            ->default('#2563EB'),
                        Forms\Components\Toggle::make('is_public')
                            ->label('CV Publik (bisa diakses via link)'),
                    ])->columns(2),

            ])->columnSpanFull(),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->circular()
                    ->disk('public')
                    ->defaultImageUrl(fn ($record) => 
                        'https://ui-avatars.com/api/?name=' . urlencode($record->full_name) . '&background=2563EB&color=fff'
                    ),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('job_title')
                    ->label('Posisi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('template')
                    ->label('Template')
                    ->colors([
                        'primary' => 'modern',
                        'success' => 'classic',
                        'warning' => 'minimal',
                    ]),
                Tables\Columns\IconColumn::make('is_public')
                    ->label('Publik')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('template')
                    ->options([
                        'modern'  => 'Modern',
                        'classic' => 'Classic',
                        'minimal' => 'Minimal',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('preview')
                    ->label('Preview')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Cv $record) => route('cv.preview', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('download')
                    ->label('Download PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (Cv $record) => route('cv.download', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCvs::route('/'),
            'create' => Pages\CreateCv::route('/create'),
            'edit'   => Pages\EditCv::route('/{record}/edit'),
        ];
    }
}