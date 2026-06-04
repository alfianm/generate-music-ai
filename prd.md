Berikut versi **Markdown lengkap** yang bisa langsung kamu kasih ke AI coding agent.

````md
# PRD & Technical Specification — MoodTrack Studio

## 1. Product Name

**MoodTrack Studio**

## 2. Product Positioning

MoodTrack Studio adalah **AI-assisted music production studio** untuk membuat musik original, thumbnail YouTube, metadata, dan release package secara terkurasi.

Produk ini **bukan** sekadar generator musik otomatis massal. Fokus utama produk adalah membantu kreator membuat konten musik YouTube yang lebih rapi, original, punya identitas visual, dan tidak terasa seperti AI Slop.

## 3. Core Idea

User dapat membuat project musik berdasarkan genre, mood, durasi, instrumen, dan tujuan penggunaan. Sistem akan membantu membuat:

- Creative brief musik
- Beberapa variasi track
- Quality check sederhana
- Thumbnail sesuai jenis musik
- Judul YouTube
- Deskripsi YouTube
- Tags
- Export package berupa audio, thumbnail, metadata, dan nantinya video visualizer

## 4. Target User

Target user utama:

- YouTube music creator
- Channel lofi / ambient / study music
- Programmer yang ingin membuat background music channel
- Content creator yang ingin musik original
- Agency konten yang butuh workflow cepat tapi tetap terkurasi

## 5. Product Goal

Membangun website yang membantu user membuat paket konten musik YouTube dengan kualitas yang layak dipublikasikan.

Output utama:

```text
Original Music + Thumbnail + Metadata + Export Package
````

## 6. Main Differentiator

Fitur pembeda utama:

1. **Anti AI-Slop Quality Gate**
2. **License & Generation Ledger**
3. **Channel Identity Kit**
4. **Human Review Required**
5. **Consistent Music + Visual Branding**

Produk tidak boleh diarahkan menjadi auto-spam generator.

---

# 7. MVP Scope

## MVP Features

MVP harus memiliki fitur berikut:

1. Authentication
2. Dashboard
3. Project management
4. Music creative brief generator
5. Music generation request
6. Thumbnail generation request
7. YouTube metadata generator
8. Quality checklist
9. License ledger
10. Export ZIP package
11. Project detail page
12. Basic user settings

## Not Included in MVP

Untuk versi pertama, jangan buat dulu:

* Auto-upload ke YouTube
* Payment subscription
* Full advanced mastering
* Collaborative workspace
* Multi-user team management
* Public marketplace
* Mobile app

---

# 8. Tech Stack

## Backend

Gunakan:

* Laravel
* PostgreSQL
* Redis
* Laravel Queue
* Laravel Scheduler
* Laravel Storage
* Laravel Sanctum jika butuh API token internal
* FFmpeg untuk audio/video processing
* ZIP export menggunakan PHP ZipArchive atau library Laravel-compatible

## Frontend

Gunakan:

* Laravel Inertia
* React
* TypeScript
* Tailwind CSS
* shadcn/ui
* Lucide React icons
* React Hook Form
* Zod untuk validation frontend
* TanStack Table untuk table data jika dibutuhkan

## Dashboard UI

Dashboard harus menggunakan komponen shadcn/ui.

Komponen yang disarankan:

* Button
* Card
* Badge
* Tabs
* Dialog
* Sheet
* Dropdown Menu
* Input
* Textarea
* Select
* Slider
* Switch
* Progress
* Table
* Alert
* Separator
* Tooltip
* Skeleton
* Toast / Sonner

## Storage

Gunakan storage abstraction Laravel.

Default local untuk development.

Siapkan support untuk:

* S3-compatible storage
* Cloudflare R2
* AWS S3
* Google Cloud Storage jika diperlukan nanti

## AI Provider

Jangan hardcode provider langsung di controller.

Buat abstraction:

```php
App\Services\AI\Music\MusicProviderInterface
App\Services\AI\Image\ImageProviderInterface
App\Services\AI\Text\TextProviderInterface
```

Provider bisa diganti dengan mudah.

Contoh implementasi awal:

```php
App\Services\AI\Music\MockMusicProvider
App\Services\AI\Image\MockImageProvider
App\Services\AI\Text\MockTextProvider
```

MVP boleh menggunakan mock provider terlebih dahulu agar aplikasi bisa berjalan end-to-end.

---

# 9. Core Product Flow

## Main Flow

```text
User login
    ↓
User membuat Project
    ↓
User memilih genre, mood, durasi, BPM, key, instrument, use case
    ↓
Sistem membuat Creative Brief
    ↓
User approve / edit Creative Brief
    ↓
Sistem generate beberapa variasi musik
    ↓
User memilih track terbaik
    ↓
Sistem menjalankan Quality Gate
    ↓
User generate thumbnail
    ↓
User generate YouTube metadata
    ↓
User menyelesaikan checklist
    ↓
User export package
```

---

# 10. User Roles

Untuk MVP cukup satu role:

```text
User
```

Siapkan struktur agar nanti bisa dikembangkan:

```text
Admin
User
```

Admin panel belum wajib dibuat.

---

# 11. Main Entities

## User

User adalah pemilik project.

## Project

Project merepresentasikan satu paket konten musik.

Contoh:

```text
Rainy Coding Session Vol. 01
```

## Music Generation

Satu project bisa memiliki banyak hasil generate musik.

## Thumbnail Generation

Satu project bisa memiliki banyak hasil thumbnail.

## Metadata Generation

Satu project bisa memiliki beberapa versi title, description, dan tags.

## Quality Check

Checklist dan scoring untuk memastikan output tidak terasa seperti AI Slop.

## License Ledger

Catatan teknis tentang proses generation.

## Export

Hasil akhir dalam bentuk ZIP package.

---

# 12. Database Schema

## users

Gunakan default Laravel users table.

Tambahkan field jika dibutuhkan:

```php
$table->id();
$table->string('name');
$table->string('email')->unique();
$table->timestamp('email_verified_at')->nullable();
$table->string('password');
$table->rememberToken();
$table->timestamps();
```

---

## projects

```php
Schema::create('projects', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();

    $table->string('title');
    $table->string('slug');
    $table->string('status')->default('draft');

    $table->string('genre')->nullable();
    $table->string('mood')->nullable();
    $table->integer('duration_seconds')->nullable();
    $table->integer('bpm')->nullable();
    $table->string('musical_key')->nullable();
    $table->json('instruments')->nullable();
    $table->string('use_case')->nullable();

    $table->text('creative_brief')->nullable();
    $table->text('negative_prompt')->nullable();

    $table->json('channel_identity_snapshot')->nullable();

    $table->timestamps();

    $table->unique(['user_id', 'slug']);
});
```

### Project Status

Gunakan enum-like string:

```text
draft
brief_ready
generating_music
music_ready
generating_thumbnail
thumbnail_ready
metadata_ready
review_required
ready_to_export
exporting
exported
failed
```

---

## music_generations

```php
Schema::create('music_generations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();

    $table->string('provider')->nullable();
    $table->string('model')->nullable();

    $table->longText('prompt');
    $table->longText('negative_prompt')->nullable();

    $table->string('status')->default('pending');

    $table->integer('duration_seconds')->nullable();
    $table->integer('bpm')->nullable();
    $table->string('musical_key')->nullable();

    $table->string('audio_disk')->nullable();
    $table->string('audio_path')->nullable();
    $table->string('audio_mime')->nullable();
    $table->unsignedBigInteger('audio_size')->nullable();

    $table->string('waveform_disk')->nullable();
    $table->string('waveform_path')->nullable();

    $table->json('analysis')->nullable();
    $table->decimal('quality_score', 5, 2)->nullable();

    $table->boolean('is_selected')->default(false);

    $table->json('provider_response')->nullable();
    $table->text('error_message')->nullable();

    $table->timestamps();
});
```

### Music Generation Status

```text
pending
processing
completed
failed
rejected
selected
```

---

## thumbnail_generations

```php
Schema::create('thumbnail_generations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();

    $table->string('provider')->nullable();
    $table->string('model')->nullable();

    $table->longText('prompt');
    $table->string('style')->nullable();

    $table->string('status')->default('pending');

    $table->string('image_disk')->nullable();
    $table->string('image_path')->nullable();
    $table->string('image_mime')->nullable();
    $table->unsignedBigInteger('image_size')->nullable();

    $table->decimal('quality_score', 5, 2)->nullable();

    $table->boolean('is_selected')->default(false);

    $table->json('provider_response')->nullable();
    $table->text('error_message')->nullable();

    $table->timestamps();
});
```

---

## metadata_generations

```php
Schema::create('metadata_generations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();

    $table->string('title');
    $table->text('description')->nullable();
    $table->json('tags')->nullable();
    $table->json('hashtags')->nullable();

    $table->string('status')->default('draft');

    $table->decimal('metadata_score', 5, 2)->nullable();
    $table->json('warnings')->nullable();

    $table->boolean('is_selected')->default(false);

    $table->timestamps();
});
```

---

## quality_checks

```php
Schema::create('quality_checks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();

    $table->foreignId('music_generation_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('thumbnail_generation_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('metadata_generation_id')->nullable()->constrained()->nullOnDelete();

    $table->decimal('overall_score', 5, 2)->nullable();

    $table->decimal('originality_score', 5, 2)->nullable();
    $table->decimal('repetition_score', 5, 2)->nullable();
    $table->decimal('audio_artifact_score', 5, 2)->nullable();
    $table->decimal('dynamic_range_score', 5, 2)->nullable();
    $table->decimal('loop_smoothness_score', 5, 2)->nullable();
    $table->decimal('thumbnail_uniqueness_score', 5, 2)->nullable();
    $table->decimal('metadata_spam_score', 5, 2)->nullable();

    $table->json('checklist')->nullable();
    $table->json('warnings')->nullable();
    $table->json('recommendations')->nullable();

    $table->boolean('passed')->default(false);

    $table->timestamps();
});
```

---

## license_ledgers

```php
Schema::create('license_ledgers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();

    $table->foreignId('music_generation_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('thumbnail_generation_id')->nullable()->constrained()->nullOnDelete();

    $table->string('asset_type');
    $table->string('provider')->nullable();
    $table->string('model')->nullable();

    $table->longText('prompt')->nullable();
    $table->longText('negative_prompt')->nullable();

    $table->string('license_type')->nullable();
    $table->boolean('commercial_use_allowed')->default(false);
    $table->text('license_snapshot')->nullable();

    $table->string('asset_hash')->nullable();
    $table->timestamp('generated_at')->nullable();

    $table->json('raw_metadata')->nullable();

    $table->timestamps();
});
```

### Asset Type

```text
music
thumbnail
metadata
video
export
```

---

## channel_identities

```php
Schema::create('channel_identities', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();

    $table->string('channel_name');
    $table->string('brand_style')->nullable();

    $table->json('preferred_genres')->nullable();
    $table->json('preferred_moods')->nullable();
    $table->json('color_palette')->nullable();
    $table->json('thumbnail_style_rules')->nullable();

    $table->text('description_template')->nullable();
    $table->string('title_format')->nullable();

    $table->timestamps();
});
```

---

## exports

```php
Schema::create('exports', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();

    $table->string('status')->default('pending');

    $table->string('zip_disk')->nullable();
    $table->string('zip_path')->nullable();
    $table->unsignedBigInteger('zip_size')->nullable();

    $table->string('mp3_path')->nullable();
    $table->string('wav_path')->nullable();
    $table->string('thumbnail_path')->nullable();
    $table->string('video_path')->nullable();

    $table->json('manifest')->nullable();

    $table->text('error_message')->nullable();

    $table->timestamps();
});
```

---

# 13. Laravel Models

Buat model berikut:

```text
User
Project
MusicGeneration
ThumbnailGeneration
MetadataGeneration
QualityCheck
LicenseLedger
ChannelIdentity
Export
```

## Relationships

### User

```php
public function projects()
public function channelIdentities()
```

### Project

```php
public function user()
public function musicGenerations()
public function thumbnailGenerations()
public function metadataGenerations()
public function qualityChecks()
public function licenseLedgers()
public function exports()
public function selectedMusic()
public function selectedThumbnail()
public function selectedMetadata()
```

### MusicGeneration

```php
public function project()
public function licenseLedger()
```

### ThumbnailGeneration

```php
public function project()
public function licenseLedger()
```

---

# 14. Routes

Gunakan route group auth.

```php
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('projects', ProjectController::class);

    Route::post('/projects/{project}/generate-brief', [ProjectBriefController::class, 'store'])
        ->name('projects.generate-brief');

    Route::post('/projects/{project}/generate-music', [MusicGenerationController::class, 'store'])
        ->name('projects.generate-music');

    Route::post('/projects/{project}/music/{musicGeneration}/select', [MusicGenerationController::class, 'select'])
        ->name('projects.music.select');

    Route::post('/projects/{project}/generate-thumbnail', [ThumbnailGenerationController::class, 'store'])
        ->name('projects.generate-thumbnail');

    Route::post('/projects/{project}/thumbnails/{thumbnailGeneration}/select', [ThumbnailGenerationController::class, 'select'])
        ->name('projects.thumbnail.select');

    Route::post('/projects/{project}/generate-metadata', [MetadataGenerationController::class, 'store'])
        ->name('projects.generate-metadata');

    Route::post('/projects/{project}/metadata/{metadataGeneration}/select', [MetadataGenerationController::class, 'select'])
        ->name('projects.metadata.select');

    Route::post('/projects/{project}/quality-check', [QualityCheckController::class, 'store'])
        ->name('projects.quality-check');

    Route::post('/projects/{project}/exports', [ExportController::class, 'store'])
        ->name('projects.exports.store');

    Route::get('/projects/{project}/exports/{export}/download', [ExportController::class, 'download'])
        ->name('projects.exports.download');

    Route::resource('channel-identities', ChannelIdentityController::class);
});
```

---

# 15. Controllers

Buat controller:

```text
DashboardController
ProjectController
ProjectBriefController
MusicGenerationController
ThumbnailGenerationController
MetadataGenerationController
QualityCheckController
ExportController
ChannelIdentityController
```

## DashboardController@index

Menampilkan:

* Total projects
* Projects by status
* Recent projects
* Total generated music
* Total exports
* Quality average

## ProjectController

Fungsi:

* index
* create
* store
* show
* edit
* update
* destroy

## ProjectBriefController@store

Membuat creative brief dari input project.

Jika text AI provider belum tersedia, gunakan template generator lokal.

## MusicGenerationController@store

Membuat 3 music generation jobs secara async.

Default:

```text
variation_count = 3
```

Dispatch:

```php
GenerateMusicJob::dispatch($musicGeneration);
```

## ThumbnailGenerationController@store

Membuat thumbnail berdasarkan selected music dan creative brief.

Dispatch:

```php
GenerateThumbnailJob::dispatch($thumbnailGeneration);
```

## MetadataGenerationController@store

Generate title, description, tags.

Harus menghindari:

* clickbait berlebihan
* keyword stuffing
* klaim palsu
* nama artis terkenal
* misleading metadata

## QualityCheckController@store

Menjalankan scoring dan checklist.

Minimal cek:

* project punya selected music
* project punya selected thumbnail
* project punya selected metadata
* user menyelesaikan manual checklist
* metadata tidak terlalu spam
* prompt tidak berisi imitasi artis terkenal

## ExportController@store

Membuat ZIP package.

Isi ZIP:

```text
/audio/final-track.mp3
/audio/final-track.wav jika tersedia
/thumbnail/thumbnail.png
/metadata/youtube-title.txt
/metadata/youtube-description.txt
/metadata/youtube-tags.txt
/license/license-ledger.json
/manifest.json
```

---

# 16. Services

Buat service layer agar controller tetap bersih.

```text
App\Services\Project\ProjectBriefService
App\Services\AI\Music\MusicGenerationService
App\Services\AI\Image\ThumbnailGenerationService
App\Services\AI\Text\MetadataGenerationService
App\Services\Quality\QualityCheckService
App\Services\License\LicenseLedgerService
App\Services\Export\ExportPackageService
App\Services\Audio\AudioAnalysisService
App\Services\Audio\AudioHashService
```

---

# 17. AI Provider Interfaces

## MusicProviderInterface

```php
namespace App\Services\AI\Music;

interface MusicProviderInterface
{
    public function generate(array $payload): MusicGenerationResult;
}
```

## MusicGenerationResult

```php
class MusicGenerationResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $audioPath,
        public readonly ?string $mimeType,
        public readonly ?int $size,
        public readonly ?array $metadata = [],
        public readonly ?string $errorMessage = null,
    ) {}
}
```

## ImageProviderInterface

```php
namespace App\Services\AI\Image;

interface ImageProviderInterface
{
    public function generate(array $payload): ImageGenerationResult;
}
```

## TextProviderInterface

```php
namespace App\Services\AI\Text;

interface TextProviderInterface
{
    public function generate(array $payload): TextGenerationResult;
}
```

---

# 18. Jobs

Buat queued jobs:

```text
GenerateMusicJob
AnalyzeMusicJob
GenerateThumbnailJob
GenerateMetadataJob
RunQualityCheckJob
CreateExportPackageJob
```

## GenerateMusicJob

Steps:

1. Update status menjadi processing
2. Call MusicGenerationService
3. Simpan file audio
4. Update status completed
5. Buat LicenseLedger
6. Dispatch AnalyzeMusicJob

## AnalyzeMusicJob

Steps:

1. Ambil audio file
2. Jalankan basic audio analysis
3. Simpan hasil analysis
4. Hitung quality_score sederhana

Analysis minimal:

```json
{
  "duration_seconds": 120,
  "estimated_bpm": 76,
  "peak_level": -1.2,
  "average_level": -14.0,
  "silence_detected": false,
  "loop_candidate": true
}
```

## GenerateThumbnailJob

Steps:

1. Generate prompt thumbnail
2. Call image provider
3. Simpan image
4. Buat LicenseLedger

## GenerateMetadataJob

Steps:

1. Generate title
2. Generate description
3. Generate tags
4. Validasi metadata spam
5. Simpan hasil

## CreateExportPackageJob

Steps:

1. Ambil selected music
2. Ambil selected thumbnail
3. Ambil selected metadata
4. Ambil license ledger
5. Buat manifest.json
6. Buat ZIP
7. Update export status

---

# 19. Anti AI-Slop Rules

Sistem wajib punya guardrail.

## Forbidden Prompt Terms

Buat config:

```php
config/ai_safety.php
```

Isi:

```php
return [
    'forbidden_artist_imitation_terms' => [
        'in the style of',
        'sound like',
        'similar to',
        'copy',
        'imitate',
        'clone voice',
        'same as',
    ],

    'forbidden_metadata_terms' => [
        'official',
        'original soundtrack',
        'copyright free guaranteed',
        '100% monetizable guaranteed',
    ],
];
```

## Prompt Guard

Jika user memasukkan nama artis atau permintaan meniru artis, sistem harus menampilkan warning:

```text
Avoid referencing real artists or copyrighted works. Please describe the musical characteristics instead.
```

## Metadata Guard

Title dan description tidak boleh:

* keyword stuffing
* misleading
* mengklaim official
* menggunakan nama artis terkenal untuk numpang search
* menjanjikan monetisasi pasti

## Quality Gate Checklist

Sebelum export, user harus mencentang:

```text
[ ] Saya sudah mendengarkan track ini.
[ ] Track ini tidak terdengar seperti lagu terkenal.
[ ] Track ini tidak memakai nama artis terkenal sebagai referensi.
[ ] Track ini tidak mengandung vocal clone.
[ ] Thumbnail tidak menggunakan karakter copyrighted.
[ ] Metadata tidak misleading.
[ ] Saya memahami bahwa hasil tetap perlu dicek sebelum upload.
```

Jika belum lengkap, tombol export disabled.

---

# 20. Quality Scoring

Buat scoring sederhana dulu.

## Score Components

```text
Originality Score
Repetition Score
Audio Artifact Score
Dynamic Range Score
Loop Smoothness Score
Thumbnail Uniqueness Score
Metadata Spam Score
```

## Overall Score Formula

```text
overall_score =
(originality_score * 0.25) +
((100 - repetition_score) * 0.15) +
((100 - audio_artifact_score) * 0.20) +
(dynamic_range_score * 0.10) +
(loop_smoothness_score * 0.10) +
(thumbnail_uniqueness_score * 0.10) +
((100 - metadata_spam_score) * 0.10)
```

Catatan:

* `repetition_score` makin tinggi berarti makin buruk.
* `audio_artifact_score` makin tinggi berarti makin buruk.
* `metadata_spam_score` makin tinggi berarti makin buruk.

## Passing Rule

```text
overall_score >= 70
manual checklist completed
selected music exists
selected thumbnail exists
selected metadata exists
```

---

# 21. Creative Brief Generator

Input:

```text
Genre
Mood
Duration
BPM
Key
Instruments
Use Case
Energy Level
Loopable
```

Output contoh:

```text
Create an original instrumental lofi hiphop track.

Mood:
Calm, nostalgic, focused, rainy night.

Tempo:
76 BPM.

Key:
D minor.

Duration:
Around 2 minutes.

Instrumentation:
Warm Rhodes piano, mellow upright bass, soft kick, brushed snare, subtle vinyl texture, light rain ambience.

Structure:
8-bar intro, 32-bar main groove, 16-bar melodic variation, 8-bar outro.

Mix Direction:
Warm, soft high-end, no harsh cymbals, no vocals.

Avoid:
Famous artist imitation, recognizable melodies, copyrighted song references, excessive repetition.
```

---

# 22. Thumbnail Prompt Generator

Input:

```text
Genre
Mood
Project Title
Channel Identity
Selected Music Analysis
```

Output contoh:

```text
Create a YouTube thumbnail for a lofi study music video.

Scene:
Cozy bedroom desk at night, rain on the window, warm desk lamp, headphones, notebook, small plant.

Mood:
Calm, nostalgic, focused.

Style:
Polished anime-inspired digital illustration, cinematic lighting, soft blue and amber palette.

Composition:
Subject on the left, empty space on the right for title text.

Format:
16:9 YouTube thumbnail, high contrast, clean details, not cluttered.

Avoid:
Real celebrity faces, copyrighted characters, text artifacts, distorted hands.
```

---

# 23. Metadata Generator

Output harus terdiri dari:

```json
{
  "title": "Rainy Coding Session — Calm Lofi Beats for Deep Focus",
  "description": "...",
  "tags": ["lofi", "study music", "coding music", "focus music"],
  "hashtags": ["#lofi", "#studymusic", "#codingmusic"]
}
```

## Title Rules

Title harus:

* Natural
* Tidak keyword stuffing
* Tidak clickbait
* Maksimal 100 karakter
* Mengandung mood/use case

Contoh bagus:

```text
Rainy Coding Session — Calm Lofi Beats for Deep Focus
```

Contoh buruk:

```text
LOFI STUDY MUSIC CODING MUSIC RELAXING MUSIC SLEEP MUSIC BEST MUSIC 2026
```

## Description Template

```text
A calm instrumental lofi track designed for coding, studying, and deep focus.

Mood:
Rainy night, warm desk lamp, nostalgic atmosphere.

Best for:
- Coding
- Studying
- Reading
- Deep work
- Relaxing

This track was created as an original AI-assisted composition and reviewed before publishing.

Do not reupload without permission.
```

---

# 24. Dashboard Pages

## Main Layout

Gunakan layout modern dengan shadcn/ui.

Sidebar:

```text
Dashboard
Projects
Create Project
Channel Identity
Exports
Settings
```

Topbar:

```text
Search
Create Project button
User dropdown
```

## Dashboard Page

Cards:

```text
Total Projects
Music Generated
Ready to Export
Average Quality Score
```

Sections:

```text
Recent Projects
Generation Queue
Latest Exports
Tips to Avoid AI Slop
```

## Projects Index Page

Table columns:

```text
Title
Genre
Mood
Status
Quality Score
Updated At
Actions
```

Actions:

```text
Open
Edit
Delete
Export
```

## Project Create Page

Form sections:

### Basic Info

```text
Project Title
Genre
Mood
Use Case
```

### Music Direction

```text
Duration
BPM
Key
Instruments
Energy Level
Loopable
```

### Safety

```text
Negative Prompt
Avoid Artist Imitation
Avoid Copyrighted References
```

Button:

```text
Create Project
```

## Project Detail Page

Use Tabs:

```text
Overview
Creative Brief
Music
Thumbnail
Metadata
Quality Gate
Export
License Ledger
```

### Overview Tab

Show:

```text
Project status
Selected music
Selected thumbnail
Selected metadata
Quality score
Next recommended action
```

### Creative Brief Tab

Show editable creative brief.

Buttons:

```text
Generate Brief
Save Brief
```

### Music Tab

Show generated music cards.

Each card:

```text
Audio player
Duration
BPM
Quality Score
Status Badge
Select button
Regenerate button
```

Main action:

```text
Generate 3 Music Variations
```

### Thumbnail Tab

Show thumbnail grid.

Each card:

```text
Image preview
Prompt
Quality score
Select button
Regenerate button
```

### Metadata Tab

Show title, description, tags.

Allow editing before export.

### Quality Gate Tab

Show:

```text
Overall Score
Score breakdown
Warnings
Manual checklist
```

Export should be disabled if checklist not completed.

### Export Tab

Show:

```text
Create Export Package
Export Status
Download ZIP
Export History
```

### License Ledger Tab

Show table:

```text
Asset Type
Provider
Model
Generated At
Commercial Use
Asset Hash
```

---

# 25. UI Design Direction

Use clean studio-style UI.

## Visual Style

```text
Background: neutral, dark/light compatible
Cards: rounded-2xl, soft shadow
Spacing: generous
Typography: clean and modern
Accent: calm blue/purple
```

## UI Feeling

Produk harus terasa seperti:

```text
Notion + music studio + YouTube creator dashboard
```

Bukan seperti dashboard admin lama.

## shadcn Component Usage

Gunakan:

```tsx
<Card>
  <CardHeader>
    <CardTitle />
    <CardDescription />
  </CardHeader>
  <CardContent />
</Card>
```

Gunakan badge untuk status:

```tsx
<Badge variant="secondary">Draft</Badge>
<Badge variant="default">Ready</Badge>
<Badge variant="destructive">Failed</Badge>
```

Gunakan progress untuk score:

```tsx
<Progress value={qualityScore} />
```

---

# 26. Suggested Folder Structure

## Laravel Backend

```text
app/
  Http/
    Controllers/
      DashboardController.php
      ProjectController.php
      ProjectBriefController.php
      MusicGenerationController.php
      ThumbnailGenerationController.php
      MetadataGenerationController.php
      QualityCheckController.php
      ExportController.php
      ChannelIdentityController.php

  Jobs/
    GenerateMusicJob.php
    AnalyzeMusicJob.php
    GenerateThumbnailJob.php
    GenerateMetadataJob.php
    RunQualityCheckJob.php
    CreateExportPackageJob.php

  Models/
    Project.php
    MusicGeneration.php
    ThumbnailGeneration.php
    MetadataGeneration.php
    QualityCheck.php
    LicenseLedger.php
    ChannelIdentity.php
    Export.php

  Services/
    AI/
      Music/
        MusicProviderInterface.php
        MockMusicProvider.php
        MusicGenerationResult.php
      Image/
        ImageProviderInterface.php
        MockImageProvider.php
        ImageGenerationResult.php
      Text/
        TextProviderInterface.php
        MockTextProvider.php
        TextGenerationResult.php

    Project/
      ProjectBriefService.php

    Quality/
      QualityCheckService.php

    License/
      LicenseLedgerService.php

    Export/
      ExportPackageService.php

    Audio/
      AudioAnalysisService.php
      AudioHashService.php
```

## React Frontend

```text
resources/js/
  Components/
    AppSidebar.tsx
    Topbar.tsx
    StatusBadge.tsx
    QualityScoreCard.tsx
    AudioPlayerCard.tsx
    ThumbnailCard.tsx
    MetadataEditor.tsx
    QualityChecklist.tsx
    LicenseLedgerTable.tsx

  Layouts/
    AuthenticatedLayout.tsx

  Pages/
    Dashboard.tsx
    Projects/
      Index.tsx
      Create.tsx
      Show.tsx
      Edit.tsx
    ChannelIdentities/
      Index.tsx
      Create.tsx
      Edit.tsx
    Settings/
      Index.tsx

  lib/
    utils.ts
    project-status.ts
    quality.ts

  types/
    project.ts
    music-generation.ts
    thumbnail-generation.ts
    metadata-generation.ts
    quality-check.ts
```

---

# 27. Validation Rules

## Project Store Request

```php
'title' => ['required', 'string', 'max:120'],
'genre' => ['required', 'string', 'max:80'],
'mood' => ['required', 'string', 'max:120'],
'duration_seconds' => ['required', 'integer', 'min:30', 'max:600'],
'bpm' => ['nullable', 'integer', 'min:40', 'max:220'],
'musical_key' => ['nullable', 'string', 'max:20'],
'instruments' => ['nullable', 'array'],
'use_case' => ['required', 'string', 'max:80'],
'negative_prompt' => ['nullable', 'string', 'max:1000'],
```

## Metadata Validation

```php
'title' => ['required', 'string', 'max:100'],
'description' => ['nullable', 'string', 'max:5000'],
'tags' => ['nullable', 'array', 'max:30'],
'tags.*' => ['string', 'max:50'],
```

---

# 28. Policies

User hanya boleh mengakses project miliknya sendiri.

Buat policy:

```text
ProjectPolicy
MusicGenerationPolicy
ThumbnailGenerationPolicy
MetadataGenerationPolicy
ExportPolicy
ChannelIdentityPolicy
```

Minimal methods:

```php
view
create
update
delete
```

---

# 29. Config

Buat config:

```text
config/moodtrack.php
config/ai_safety.php
config/ai_providers.php
```

## moodtrack.php

```php
return [
    'default_music_variation_count' => 3,
    'max_music_variation_count' => 5,

    'default_thumbnail_variation_count' => 3,
    'max_thumbnail_variation_count' => 5,

    'min_quality_score_to_export' => 70,

    'max_duration_seconds' => 600,
];
```

## ai_providers.php

```php
return [
    'music_provider' => env('MUSIC_PROVIDER', 'mock'),
    'image_provider' => env('IMAGE_PROVIDER', 'mock'),
    'text_provider' => env('TEXT_PROVIDER', 'mock'),
];
```

---

# 30. Environment Variables

Tambahkan ke `.env.example`:

```env
MUSIC_PROVIDER=mock
IMAGE_PROVIDER=mock
TEXT_PROVIDER=mock

MUSIC_API_KEY=
IMAGE_API_KEY=
TEXT_API_KEY=

FFMPEG_BINARY=/usr/bin/ffmpeg
FFPROBE_BINARY=/usr/bin/ffprobe

EXPORT_DISK=local
MEDIA_DISK=local
```

---

# 31. Export Manifest Example

Saat export ZIP dibuat, tambahkan `manifest.json`.

```json
{
  "project": {
    "title": "Rainy Coding Session Vol. 01",
    "genre": "lofi",
    "mood": "rainy night, calm, focused",
    "duration_seconds": 120,
    "bpm": 76,
    "key": "D minor"
  },
  "selected_assets": {
    "audio": "audio/final-track.mp3",
    "thumbnail": "thumbnail/thumbnail.png",
    "metadata": "metadata/youtube-title.txt"
  },
  "quality": {
    "overall_score": 82.5,
    "passed": true
  },
  "license": {
    "commercial_use_allowed": true,
    "provider": "mock",
    "model": "mock-v1"
  },
  "generated_at": "2026-05-02T00:00:00+07:00"
}
```

---

# 32. Mock Provider Behavior

Untuk MVP, mock provider harus menghasilkan file dummy agar flow bisa dites.

## MockMusicProvider

Buat file audio dummy atau ambil sample lokal dari:

```text
storage/app/mock/audio/sample-lofi.mp3
```

Jika file tidak ada, return error yang jelas.

## MockImageProvider

Ambil sample image dari:

```text
storage/app/mock/images/sample-thumbnail.png
```

## MockTextProvider

Generate creative brief, title, description, dan tags dari template lokal.

---

# 33. Error Handling

Setiap job harus menangani error.

Jika gagal:

```php
$status = 'failed';
$error_message = $exception->getMessage();
```

Frontend harus menampilkan:

```text
Generation failed. Please try again or adjust your prompt.
```

Jangan tampilkan stack trace ke user.

---

# 34. Security

Wajib:

* Gunakan auth middleware
* Gunakan policy authorization
* Jangan expose storage path internal
* Download file harus lewat signed URL atau controller authorization
* Validasi semua input
* Batasi ukuran input prompt
* Batasi jumlah generation per project
* Jangan menyimpan API key di database
* Jangan expose raw provider response ke frontend kecuali sudah disanitasi

---

# 35. Rate Limit

Tambahkan rate limit untuk generation endpoint.

Contoh:

```php
Route::middleware('throttle:10,1')->group(function () {
    // generation routes
});
```

Untuk MVP:

```text
Max 10 generation request per minute per user
```

---

# 36. Development Steps

Implementasikan secara bertahap.

## Phase 1 — Foundation

1. Install Laravel
2. Setup Inertia React TypeScript
3. Setup Tailwind
4. Setup shadcn/ui
5. Setup auth
6. Setup PostgreSQL
7. Setup Redis queue
8. Buat layout dashboard

## Phase 2 — Project CRUD

1. Buat migration projects
2. Buat Project model
3. Buat ProjectController
4. Buat ProjectPolicy
5. Buat Projects Index/Create/Show/Edit pages

## Phase 3 — Creative Brief

1. Buat ProjectBriefService
2. Buat ProjectBriefController
3. Tambahkan Creative Brief tab di project detail
4. User bisa generate dan edit brief

## Phase 4 — Music Generation

1. Buat music_generations table
2. Buat MusicProviderInterface
3. Buat MockMusicProvider
4. Buat GenerateMusicJob
5. Buat Music tab
6. Tambahkan audio player
7. User bisa select music

## Phase 5 — Thumbnail Generation

1. Buat thumbnail_generations table
2. Buat ImageProviderInterface
3. Buat MockImageProvider
4. Buat GenerateThumbnailJob
5. Buat Thumbnail tab
6. User bisa select thumbnail

## Phase 6 — Metadata

1. Buat metadata_generations table
2. Buat MetadataGenerationService
3. Buat Metadata tab
4. User bisa edit metadata

## Phase 7 — Quality Gate

1. Buat quality_checks table
2. Buat QualityCheckService
3. Buat manual checklist
4. Export disabled sampai quality gate passed

## Phase 8 — License Ledger

1. Buat license_ledgers table
2. Buat LicenseLedgerService
3. Simpan prompt, provider, model, license snapshot, asset hash
4. Tampilkan License Ledger tab

## Phase 9 — Export

1. Buat exports table
2. Buat ExportPackageService
3. Buat CreateExportPackageJob
4. Generate ZIP
5. Tambahkan download button

---

# 37. Acceptance Criteria

Aplikasi dianggap MVP selesai jika:

1. User bisa register/login.
2. User bisa membuat project musik.
3. User bisa generate creative brief.
4. User bisa generate minimal 3 music variations menggunakan mock provider.
5. User bisa memilih salah satu music result.
6. User bisa generate thumbnail menggunakan mock provider.
7. User bisa memilih thumbnail.
8. User bisa generate metadata.
9. User bisa menjalankan quality gate.
10. User harus mencentang manual checklist sebelum export.
11. User bisa export ZIP.
12. ZIP berisi audio, thumbnail, metadata, license ledger, dan manifest.
13. User tidak bisa melihat project user lain.
14. Dashboard menggunakan shadcn/ui.
15. UI responsive untuk desktop dan tablet.

---

# 38. Design Copy

Gunakan tone profesional.

## Product Headline

```text
Create original music release packages for YouTube.
```

## Dashboard Empty State

```text
Start your first music project and generate a complete YouTube-ready release package.
```

## Quality Gate Copy

```text
Before exporting, review your music, thumbnail, and metadata to avoid low-value repetitive content.
```

## Export Warning

```text
Exporting does not guarantee YouTube monetization. Always review your content before publishing.
```

---

# 39. Important Product Rules

Produk harus mengikuti prinsip berikut:

1. Jangan menjanjikan monetisasi YouTube pasti.
2. Jangan mengarahkan user untuk spam upload.
3. Jangan menyediakan fitur auto mass-upload.
4. Jangan mendorong imitasi artis terkenal.
5. Jangan membuat metadata misleading.
6. Jangan membuat thumbnail clickbait.
7. Simpan catatan generation untuk transparansi.
8. Selalu posisikan produk sebagai AI-assisted studio, bukan full automation spam tool.

---

# 40. Final Instruction for Coding Agent

Bangun aplikasi ini sebagai Laravel + Inertia React + TypeScript app dengan dashboard menggunakan shadcn/ui.

Prioritaskan arsitektur yang rapi, service layer, queued jobs, policy authorization, dan provider abstraction.

Untuk MVP, gunakan mock AI providers dulu agar semua flow bisa berjalan dari awal sampai export.

Jangan hardcode provider AI tertentu di controller.

Pastikan semua generation process asynchronous menggunakan Laravel Queue.

Pastikan export hanya bisa dilakukan jika:

```text
selected music exists
selected thumbnail exists
selected metadata exists
quality gate passed
manual checklist completed
```

Buat UI yang modern, bersih, dan cocok untuk creative production dashboard.
