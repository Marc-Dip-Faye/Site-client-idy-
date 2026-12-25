<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class MediaUploadService
{
    public function enregistrerImage(UploadedFile $fichier, string $dossier): string
    {
        $extension = strtolower($fichier->getClientOriginalExtension() ?: $fichier->extension() ?: 'jpg');
        $nom = Str::uuid()->toString().'.'.$extension;
        $chemin = $fichier->storeAs(trim($dossier, '/'), $nom, 'public');

        return '/storage/'.ltrim((string) $chemin, '/');
    }

    public function supprimerSiLocal(?string $url): void
    {
        if (! is_string($url) || ! str_starts_with($url, '/storage/')) {
            return;
        }

        $relatif = ltrim(substr($url, strlen('/storage/')), '/');

        if ($relatif !== '' && ! str_contains($relatif, '..')) {
            Storage::disk('public')->delete($relatif);
        }
    }
}
