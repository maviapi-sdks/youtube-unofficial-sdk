<?php

// Unofficial YouTube API client for PHP.
// Not affiliated with YouTube. Endpoint reference: https://maviapi.com/apis/youtube

declare(strict_types=1);

namespace YoutubeSdk;

/** An error status answered by the API. */
class ApiError extends \RuntimeException
{
    public function __construct(
        public readonly int $status,
        public readonly string $errorCode,
        string $message,
    ) {
        parent::__construct("$status $errorCode: $message", $status);
    }
}

class YoutubeClient
{
    public const DEMO_KEY = 'mvk_test_playground_5f3c1a8d';

    private string $apiKey;
    private string $baseUrl;

    /**
     * With no $apiKey it uses the MAVIAPI_API_KEY environment variable, then the
     * shared demo key.
     */
    public function __construct(?string $apiKey = null, ?string $baseUrl = null, private int $timeout = 120)
    {
        $this->apiKey = $apiKey ?: (getenv('MAVIAPI_API_KEY') ?: self::DEMO_KEY);
        $root = $baseUrl ?: (getenv('MAVIAPI_BASE_URL') ?: 'https://api.maviapi.com');
        $this->baseUrl = rtrim($root, '/') . '/v1/sites/youtube';
    }

    /**
     * Profile of a YouTube channel: id, title, handle, description, subscriber/video/view
     * counts, join date, country, external links, avatar, banner and keywords.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $channel (string): channel id (UC...), @handle, or channel URL
     *   $fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   $cursor (string): pagination.next_cursor of the previous page, sent with the
     *     same other params: the next page of the same stored copy of the list, so a walk
     *     never skips or repeats a row when the cache refreshes or the site reorders. A
     *     cursor for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function channel(?string $channel = null, ?string $fields = null, ?string $cursor = null, ?int $max_age = null): array
    {
        return $this->get('/channel', ['channel' => $channel, 'fields' => $fields, 'cursor' => $cursor, 'max_age' => $max_age]);
    }

    /**
     * One page (~30) of a channel's uploads: videos, shorts, live streams or playlists,
     * each with id, url, title, views, published time, duration and thumbnail, plus
     * `next_page_token`.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $channel (string): channel id (UC...), @handle, or channel URL
     *   $tab (string): videos, shorts, live or playlists
     *   $sort (string): latest, popular or oldest (videos, shorts and live tabs)
     *   $page_token (string): `next_page_token` from a previous call (other parameters
     *     are then ignored)
     *   $fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   $cursor (string): pagination.next_cursor of the previous page, sent with the
     *     same other params: the next page of the same stored copy of the list, so a walk
     *     never skips or repeats a row when the cache refreshes or the site reorders. A
     *     cursor for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function channelVideos(?string $channel = null, ?string $tab = null, ?string $sort = null, ?string $page_token = null, ?string $fields = null, ?string $cursor = null, ?int $max_age = null): array
    {
        return $this->get('/channel_videos', ['channel' => $channel, 'tab' => $tab, 'sort' => $sort, 'page_token' => $page_token, 'fields' => $fields, 'cursor' => $cursor, 'max_age' => $max_age]);
    }

    /**
     * One page (~20) of comments on a video.
     *
     * Each comment has a replies_token that, passed back as page_token, lists that
     * comment's replies. The total comment count is returned on the first page. Use
     * next_page_token for the next page.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $video_id (string): 11-character video id or video URL
     *   $sort (string): top or newest
     *   $page_token (string): `next_page_token` or a comment's `replies_token` from a
     *     previous call (video_id/sort then ignored)
     *   $fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   $cursor (string): pagination.next_cursor of the previous page, sent with the
     *     same other params: the next page of the same stored copy of the list, so a walk
     *     never skips or repeats a row when the cache refreshes or the site reorders. A
     *     cursor for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function comments(?string $video_id = null, ?string $sort = null, ?string $page_token = null, ?string $fields = null, ?string $cursor = null, ?int $max_age = null): array
    {
        return $this->get('/comments', ['video_id' => $video_id, 'sort' => $sort, 'page_token' => $page_token, 'fields' => $fields, 'cursor' => $cursor, 'max_age' => $max_age]);
    }

    /**
     * A playlist's details and one page (up to ~100) of its videos, in order.
     *
     * Returns next_page_token for the next page of videos.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $playlist_id (string): playlist id (PL..., UU..., OLAK...) or a playlist URL
     *   $page_token (string): `next_page_token` from a previous call to get the next
     *     page of videos (playlist_id then ignored)
     *   $fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   $cursor (string): pagination.next_cursor of the previous page, sent with the
     *     same other params: the next page of the same stored copy of the list, so a walk
     *     never skips or repeats a row when the cache refreshes or the site reorders. A
     *     cursor for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function playlist(?string $playlist_id = null, ?string $page_token = null, ?string $fields = null, ?string $cursor = null, ?int $max_age = null): array
    {
        return $this->get('/playlist', ['playlist_id' => $playlist_id, 'page_token' => $page_token, 'fields' => $fields, 'cursor' => $cursor, 'max_age' => $max_age]);
    }

    /**
     * Search YouTube: one page (~20) of videos, shorts, channels and playlists for a
     * query.
     *
     * Returns next_page_token for the following page and estimated_results.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $query (string): search text
     *   $type (string): all, video, short, channel, playlist or movie
     *   $sort (string): relevance or popularity
     *   $upload_date (string): any, today, week, month or year
     *   $duration (string): any, short (under 3 min), medium (3-20 min) or long (over 20
     *     min)
     *   $page_token (string): `next_page_token` from a previous call to get the next
     *     page (other parameters are then ignored)
     *   $fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   $cursor (string): pagination.next_cursor of the previous page, sent with the
     *     same other params: the next page of the same stored copy of the list, so a walk
     *     never skips or repeats a row when the cache refreshes or the site reorders. A
     *     cursor for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function search(?string $query = null, ?string $type = null, ?string $sort = null, ?string $upload_date = null, ?string $duration = null, ?string $page_token = null, ?string $fields = null, ?string $cursor = null, ?int $max_age = null): array
    {
        return $this->get('/search', ['query' => $query, 'type' => $type, 'sort' => $sort, 'upload_date' => $upload_date, 'duration' => $duration, 'page_token' => $page_token, 'fields' => $fields, 'cursor' => $cursor, 'max_age' => $max_age]);
    }

    /**
     * Search YouTube and return one page of results (videos, shorts, channels, playlists)
     * in YouTube's own ranking, like /search, with cleaner fields.
     *
     * Every video and short row carries published_at, duration_seconds (null for a live
     * stream) and views (exact integer). Also returns next_page_token and
     * estimated_results. Invalid parameter values answer 400 naming the parameter.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $query (string): search text
     *   $type (string): all, video (regular videos only: no shorts, channels or
     *     playlists), short, channel, playlist or movie. One of: all, video, short,
     *     channel, playlist, movie
     *   $sort (string): relevance or popularity. One of: relevance, popularity
     *   $upload_date (string): any, today, week, month or year. One of: any, today,
     *     week, month, year
     *   $duration (string): any, short (under 4 min), medium (4-20 min) or long (over 20
     *     min), YouTube's own length buckets. One of: any, short, medium, long
     *   $min_duration (integer): keep only videos/shorts at least this many seconds long
     *     (drops channels, playlists and live streams)
     *   $max_duration (integer): keep only videos/shorts at most this many seconds long
     *     (drops channels, playlists and live streams)
     *   $lang (string): ISO 639-1 language code (e.g. en, de, ja); results in that
     *     language are ranked first
     *   $region (string): ISO 3166-1 alpha-2 country code (e.g. US, DE, JP) the search
     *     is run for
     *   $page_token (string): `next_page_token` from a previous call; it carries that
     *     call's filters, so other parameters are ignored
     *   $fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   $cursor (string): pagination.next_cursor of the previous page, sent with the
     *     same other params: the next page of the same stored copy of the list, so a walk
     *     never skips or repeats a row when the cache refreshes or the site reorders. A
     *     cursor for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function searchParsed(?string $query = null, ?string $type = null, ?string $sort = null, ?string $upload_date = null, ?string $duration = null, ?int $min_duration = null, ?int $max_duration = null, ?string $lang = null, ?string $region = null, ?string $page_token = null, ?string $fields = null, ?string $cursor = null, ?int $max_age = null): array
    {
        return $this->get('/search_parsed', ['query' => $query, 'type' => $type, 'sort' => $sort, 'upload_date' => $upload_date, 'duration' => $duration, 'min_duration' => $min_duration, 'max_duration' => $max_duration, 'lang' => $lang, 'region' => $region, 'page_token' => $page_token, 'fields' => $fields, 'cursor' => $cursor, 'max_age' => $max_age]);
    }

    /**
     * YouTube search autocomplete suggestions for a partial query, as a list of strings
     * (up to ~10).
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $query (string): partial search text
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function searchSuggestions(?string $query = null, ?int $max_age = null): array
    {
        return $this->get('/search_suggestions', ['query' => $query, 'max_age' => $max_age]);
    }

    /**
     * The transcript (captions) of a video in one language, as timed rows of text.
     *
     * start and duration are in seconds. Also lists every caption language the video has
     * (languages, each with code, name and whether it is auto-generated). Human-made
     * captions are preferred over auto-generated ones in the same language. A video
     * without captions returns empty languages and rows.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $video_id (string): 11-character video id, or any youtube.com / youtu.be video
     *     URL
     *   $lang (string): caption language code such as en, de or pt-BR (a bare code like
     *     pt also matches pt-BR); one of the video's `languages`. Omit for the video's own
     *     default caption language
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function transcript(?string $video_id = null, ?string $lang = null, ?int $max_age = null): array
    {
        return $this->get('/transcript', ['video_id' => $video_id, 'lang' => $lang, 'max_age' => $max_age]);
    }

    /**
     * Transcripts of up to 20 videos in one call, in the order given.
     *
     * A video without captions, or that cannot be fetched, gives a row with id and error
     * (code is invalid_id, unavailable, no_transcript or fetch_failed) instead of failing
     * the call. Chapters come from the video description and are empty when it lists none.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $ids (string): comma-separated video ids or video URLs, at most 20 (duplicates
     *     are dropped)
     *   $lang (string): comma-separated caption language codes in order of preference,
     *     such as `de,en` (a bare code like pt also matches pt-BR); when none of them
     *     exists the video's original caption language is used. Empty for always the
     *     original
     *   $fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   $cursor (string): pagination.next_cursor of the previous page, sent with the
     *     same other params: the next page of the same stored copy of the list, so a walk
     *     never skips or repeats a row when the cache refreshes or the site reorders. A
     *     cursor for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function transcripts(?string $ids = null, ?string $lang = null, ?string $fields = null, ?string $cursor = null, ?int $max_age = null): array
    {
        return $this->get('/transcripts', ['ids' => $ids, 'lang' => $lang, 'fields' => $fields, 'cursor' => $cursor, 'max_age' => $max_age]);
    }

    /**
     * Full details of one video, by video id or any YouTube video URL.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $video_id (string): 11-character video id, or any youtube.com / youtu.be video
     *     URL
     *   $fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   $cursor (string): pagination.next_cursor of the previous page, sent with the
     *     same other params: the next page of the same stored copy of the list, so a walk
     *     never skips or repeats a row when the cache refreshes or the site reorders. A
     *     cursor for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function video(?string $video_id = null, ?string $fields = null, ?string $cursor = null, ?int $max_age = null): array
    {
        return $this->get('/video', ['video_id' => $video_id, 'fields' => $fields, 'cursor' => $cursor, 'max_age' => $max_age]);
    }

    /**
     * @param array<string, scalar|null> $params
     * @return array<string, mixed>
     */
    private function get(string $path, array $params): array
    {
        $query = [];
        foreach ($params as $name => $value) {
            if ($value === null) {
                continue;
            }
            $text = is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
            $token = '{' . $name . '}';
            if (str_contains($path, $token)) {
                $path = str_replace($token, rawurlencode($text), $path);
            } else {
                $query[$name] = $text;
            }
        }
        $curl = curl_init($this->baseUrl . $path . ($query ? '?' . http_build_query($query) : ''));
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_USERAGENT => 'youtube-unofficial-sdk/0.1.0 (php)',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->apiKey, 'Accept: application/json'],
        ]);
        $body = curl_exec($curl);
        if ($body === false) {
            throw new ApiError(0, 'network_error', curl_error($curl));
        }
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $data = json_decode($body, true);
        if ($status >= 400) {
            $detail = is_array($data) ? $data : [];
            throw new ApiError(
                $status,
                (string) ($detail['error'] ?? 'http_error'),
                (string) ($detail['message'] ?? substr($body, 0, 200)),
            );
        }
        return is_array($data) ? $data : [];
    }
}
