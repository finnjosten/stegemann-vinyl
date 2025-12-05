<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MediaOrphans extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'media:orphans';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Identify and remove orphaned media files';

    /**
     * Execute the console command.
     */
    public function handle() {
        // Fetch all media records
        $mediaItems = \App\Models\Media::all();

        // Fetch all media files in storage storage/app/public/media/ and subdirectories
        $allFiles = Storage::disk('public')->allFiles('media');

        // Remove the entries for the templates directory
        $allFiles = array_filter($allFiles, function($path) {
            return !str_starts_with($path, 'media/templates/');
        });


        // Identify orphaned files
        $orphaneFiles = [];
        foreach ($allFiles as $filePath) {
            if (!$mediaItems->where('file_path', $filePath)->first()) {
                $orphaneFiles[] = $filePath;
            }
        }

        // Output orphaned files
        if (count($orphaneFiles) > 0) {
            $this->info("\nOrphaned media files found:");
            foreach ($orphaneFiles as $orphan) {
                $this->line($orphan);
            }
        } else {
            $this->info("\nNo orphaned media files found.");
        }

        // Orphan media models
        $orphanMedia = [];
        foreach ($mediaItems as $media) {
            if (!Storage::disk('public')->exists($media->file_path)) {
                $orphanMedia[] = $media;
            }
        }

        // Output orphaned media models
        if (count($orphanMedia) > 0) {
            $this->info("\nOrphaned media records found:");
            foreach ($orphanMedia as $orphan) {
                $this->line("ID: {$orphan->id}, Path: {$orphan->file_path}");
            }
        } else {
            $this->info("\nNo orphaned media records found.");
        }


        if (count($orphaneFiles) === 0 && count($orphanMedia) === 0) {
            $this->info("\nNo orphaned media files or records to delete.");
            return Command::SUCCESS;
        } else {
            // Determine confirmation: if non-interactive (e.g. --no-interaction), skip prompt and proceed
            $confirmed = !$this->input->isInteractive() ? true : $this->confirm("\nDo you want to delete these orphaned media files and records?");

            if ($confirmed) {
                // Delete orphaned files
                foreach ($orphaneFiles as $orphan) {
                    Storage::disk('public')->delete($orphan);
                    $this->line("Deleted file: {$orphan}");
                }

                // Delete orphaned media records
                foreach ($orphanMedia as $orphan) {
                    $orphan->delete();
                    $this->line("Deleted media record ID: {$orphan->id}");
                }

                $this->info("\nOrphaned media files and records deleted successfully.");
            } else {
                $this->info("\nDeletion cancelled.");
            }

            return Command::SUCCESS;
        }
    }
}
