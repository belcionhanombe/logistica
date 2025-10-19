<?php
// app/Services/YouTubeUploader.php
namespace App\Services;

use App\Models\YoutubeToken;
use Google_Client;
use Google_Service_YouTube;
use Google_Service_YouTube_Video;
use Google_Service_YouTube_VideoSnippet;
use Google_Service_YouTube_VideoStatus;
use Google_Http_MediaFileUpload;

class YouTubeUploader
{
    private Google_Client $client;
    private Google_Service_YouTube $youtube;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setAuthConfig(storage_path('app/google/youtube_oauth.json'));
        $this->client->setAccessType('offline');

        // Busca o token salvo (conforme Etapa 1)
        $row = YoutubeToken::query()->where('id', 1)->first();
        if (!$row || !$row->access_token) {
            throw new \RuntimeException('Sem token. Autoriza em /youtube/auth primeiro.');
        }

        $tokenArr = [
            'access_token'  => $row->access_token,
            'refresh_token' => $row->refresh_token,
        ];
        if ($row->expires_at) {
            $tokenArr['created']    = now()->subSeconds(
                max(0, 3600 - $row->expires_at->diffInSeconds(now()))
            )->getTimestamp();
            $tokenArr['expires_in'] = max(1, $row->expires_at->diffInSeconds(now(), false) * -1);
        }
        $this->client->setAccessToken($tokenArr);

        // Refresh se necessário e atualiza DB
        if ($this->client->isAccessTokenExpired()) {
            if (empty($row->refresh_token)) {
                throw new \RuntimeException('Refresh token ausente. Reautoriza em /youtube/auth.');
            }
            $newToken = $this->client->fetchAccessTokenWithRefreshToken($row->refresh_token);
            $this->client->setAccessToken($newToken);

            $row->access_token = $newToken['access_token'] ?? null;
            $row->expires_at   = isset($newToken['expires_in']) ? now()->addSeconds((int)$newToken['expires_in']) : null;
            $row->token_json   = json_encode($newToken);
            $row->save();
        }

        $this->youtube = new Google_Service_YouTube($this->client);
    }

    public function uploadResumable(
        string $filePath,
        string $title,
        ?string $description = '',
        array $tags = [],
        string $privacyStatus = 'private',   // private | unlisted | public
        bool $madeForKids = false,
        string $categoryId = '22'            // 22 = People & Blogs
    ): string {
        if (!is_file($filePath)) {
            throw new \InvalidArgumentException("Ficheiro não encontrado: {$filePath}");
        }

        $snippet = new Google_Service_YouTube_VideoSnippet();
        $snippet->setTitle($title);
        $snippet->setDescription($description ?? '');
        if (!empty($tags)) $snippet->setTags($tags);
        if (!empty($categoryId)) $snippet->setCategoryId($categoryId);

        $status = new Google_Service_YouTube_VideoStatus();
        $status->setPrivacyStatus($privacyStatus);
        $status->setMadeForKids($madeForKids);

        $video = new Google_Service_YouTube_Video();
        $video->setSnippet($snippet);
        $video->setStatus($status);

        $this->client->setDefer(true);
        $insert = $this->youtube->videos->insert('snippet,status', $video, ['uploadType' => 'resumable']);

        $mime = mime_content_type($filePath) ?: 'video/mp4';
        $chunkSize = 8 * 1024 * 1024; // 8MB
        $media = new Google_Http_MediaFileUpload($this->client, $insert, $mime, null, true, $chunkSize);
        $media->setFileSize(filesize($filePath));

        $statusUpload = false;
        $handle = fopen($filePath, 'rb');
        while (!$statusUpload && !feof($handle)) {
            $chunk = fread($handle, $chunkSize);
            $statusUpload = $media->nextChunk($chunk);
        }
        fclose($handle);
        $this->client->setDefer(false);

        $videoId = method_exists($statusUpload, 'getId') ? $statusUpload->getId() : ($statusUpload->id ?? null);
        if (!$videoId) throw new \RuntimeException('Upload concluído, mas sem ID retornado.');
        return $videoId;
    }
}
