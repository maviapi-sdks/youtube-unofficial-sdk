// Unofficial YouTube API client for Java 11+.
// Not affiliated with YouTube. Endpoint reference: https://maviapi.com/apis/youtube

package com.maviapi.youtube;

import java.io.IOException;
import java.io.UncheckedIOException;
import java.net.URI;
import java.net.URLEncoder;
import java.net.http.HttpClient;
import java.net.http.HttpRequest;
import java.net.http.HttpResponse;
import java.nio.charset.StandardCharsets;
import java.time.Duration;
import java.util.Map;

/** YouTube API client. Every method returns the response body: a JSON document. */
public class YoutubeClient {
    public static final String DEMO_KEY = "mvk_test_playground_5f3c1a8d";

    /** An error status answered by the API. Its body is a JSON object with "error" and "message". */
    public static class ApiError extends RuntimeException {
        private final int status;
        private final String body;

        public ApiError(int status, String body) {
            super(status + ": " + body);
            this.status = status;
            this.body = body;
        }

        public int getStatus() {
            return status;
        }

        public String getBody() {
            return body;
        }
    }

    private final String apiKey;
    private final String baseUrl;
    private final HttpClient http = HttpClient.newHttpClient();

    /** Uses the MAVIAPI_API_KEY environment variable, then the shared demo key. */
    public YoutubeClient() {
        this(null, null);
    }

    public YoutubeClient(String apiKey) {
        this(apiKey, null);
    }

    public YoutubeClient(String apiKey, String baseUrl) {
        this.apiKey = first(apiKey, System.getenv("MAVIAPI_API_KEY"), DEMO_KEY);
        String root = first(baseUrl, System.getenv("MAVIAPI_BASE_URL"), "https://api.maviapi.com");
        while (root.endsWith("/")) {
            root = root.substring(0, root.length() - 1);
        }
        this.baseUrl = root + "/v1/sites/youtube";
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
     *   channel (string): channel id (UC...), @handle, or channel URL
     *   fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   cursor (string): pagination.next_cursor of the previous page, sent with the same
     *     other params: the next page of the same stored copy of the list, so a walk never
     *     skips or repeats a row when the cache refreshes or the site reorders. A cursor
     *     for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   max_age (integer): Serve a stored answer only when it was read at most this many
     *     seconds ago (0 to 86400); older, the site is read again. Without it a stored
     *     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
     *     refresh=true. Any other value is 400 invalid_max_age
     */
    public String channel(Map<String, Object> params) {
        return get("/channel", params);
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
     *   channel (string): channel id (UC...), @handle, or channel URL
     *   tab (string): videos, shorts, live or playlists
     *   sort (string): latest, popular or oldest (videos, shorts and live tabs)
     *   page_token (string): `next_page_token` from a previous call (other parameters
     *     are then ignored)
     *   fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   cursor (string): pagination.next_cursor of the previous page, sent with the same
     *     other params: the next page of the same stored copy of the list, so a walk never
     *     skips or repeats a row when the cache refreshes or the site reorders. A cursor
     *     for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   max_age (integer): Serve a stored answer only when it was read at most this many
     *     seconds ago (0 to 86400); older, the site is read again. Without it a stored
     *     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
     *     refresh=true. Any other value is 400 invalid_max_age
     */
    public String channelVideos(Map<String, Object> params) {
        return get("/channel_videos", params);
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
     *   video_id (string): 11-character video id or video URL
     *   sort (string): top or newest
     *   page_token (string): `next_page_token` or a comment's `replies_token` from a
     *     previous call (video_id/sort then ignored)
     *   fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   cursor (string): pagination.next_cursor of the previous page, sent with the same
     *     other params: the next page of the same stored copy of the list, so a walk never
     *     skips or repeats a row when the cache refreshes or the site reorders. A cursor
     *     for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   max_age (integer): Serve a stored answer only when it was read at most this many
     *     seconds ago (0 to 86400); older, the site is read again. Without it a stored
     *     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
     *     refresh=true. Any other value is 400 invalid_max_age
     */
    public String comments(Map<String, Object> params) {
        return get("/comments", params);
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
     *   playlist_id (string): playlist id (PL..., UU..., OLAK...) or a playlist URL
     *   page_token (string): `next_page_token` from a previous call to get the next page
     *     of videos (playlist_id then ignored)
     *   fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   cursor (string): pagination.next_cursor of the previous page, sent with the same
     *     other params: the next page of the same stored copy of the list, so a walk never
     *     skips or repeats a row when the cache refreshes or the site reorders. A cursor
     *     for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   max_age (integer): Serve a stored answer only when it was read at most this many
     *     seconds ago (0 to 86400); older, the site is read again. Without it a stored
     *     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
     *     refresh=true. Any other value is 400 invalid_max_age
     */
    public String playlist(Map<String, Object> params) {
        return get("/playlist", params);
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
     *   query (string): search text
     *   type (string): all, video, short, channel, playlist or movie
     *   sort (string): relevance or popularity
     *   upload_date (string): any, today, week, month or year
     *   duration (string): any, short (under 3 min), medium (3-20 min) or long (over 20
     *     min)
     *   page_token (string): `next_page_token` from a previous call to get the next page
     *     (other parameters are then ignored)
     *   fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   cursor (string): pagination.next_cursor of the previous page, sent with the same
     *     other params: the next page of the same stored copy of the list, so a walk never
     *     skips or repeats a row when the cache refreshes or the site reorders. A cursor
     *     for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   max_age (integer): Serve a stored answer only when it was read at most this many
     *     seconds ago (0 to 86400); older, the site is read again. Without it a stored
     *     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
     *     refresh=true. Any other value is 400 invalid_max_age
     */
    public String search(Map<String, Object> params) {
        return get("/search", params);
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
     *   query (string): search text
     *   type (string): all, video (regular videos only: no shorts, channels or
     *     playlists), short, channel, playlist or movie. One of: all, video, short,
     *     channel, playlist, movie
     *   sort (string): relevance or popularity. One of: relevance, popularity
     *   upload_date (string): any, today, week, month or year. One of: any, today, week,
     *     month, year
     *   duration (string): any, short (under 4 min), medium (4-20 min) or long (over 20
     *     min), YouTube's own length buckets. One of: any, short, medium, long
     *   min_duration (integer): keep only videos/shorts at least this many seconds long
     *     (drops channels, playlists and live streams)
     *   max_duration (integer): keep only videos/shorts at most this many seconds long
     *     (drops channels, playlists and live streams)
     *   lang (string): ISO 639-1 language code (e.g. en, de, ja); results in that
     *     language are ranked first
     *   region (string): ISO 3166-1 alpha-2 country code (e.g. US, DE, JP) the search is
     *     run for
     *   page_token (string): `next_page_token` from a previous call; it carries that
     *     call's filters, so other parameters are ignored
     *   fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   cursor (string): pagination.next_cursor of the previous page, sent with the same
     *     other params: the next page of the same stored copy of the list, so a walk never
     *     skips or repeats a row when the cache refreshes or the site reorders. A cursor
     *     for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   max_age (integer): Serve a stored answer only when it was read at most this many
     *     seconds ago (0 to 86400); older, the site is read again. Without it a stored
     *     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
     *     refresh=true. Any other value is 400 invalid_max_age
     */
    public String searchParsed(Map<String, Object> params) {
        return get("/search_parsed", params);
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
     *   query (string): partial search text
     *   max_age (integer): Serve a stored answer only when it was read at most this many
     *     seconds ago (0 to 86400); older, the site is read again. Without it a stored
     *     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
     *     refresh=true. Any other value is 400 invalid_max_age
     */
    public String searchSuggestions(Map<String, Object> params) {
        return get("/search_suggestions", params);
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
     *   video_id (string): 11-character video id, or any youtube.com / youtu.be video
     *     URL
     *   lang (string): caption language code such as en, de or pt-BR (a bare code like
     *     pt also matches pt-BR); one of the video's `languages`. Omit for the video's own
     *     default caption language
     *   max_age (integer): Serve a stored answer only when it was read at most this many
     *     seconds ago (0 to 86400); older, the site is read again. Without it a stored
     *     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
     *     refresh=true. Any other value is 400 invalid_max_age
     */
    public String transcript(Map<String, Object> params) {
        return get("/transcript", params);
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
     *   ids (string): comma-separated video ids or video URLs, at most 20 (duplicates
     *     are dropped)
     *   lang (string): comma-separated caption language codes in order of preference,
     *     such as `de,en` (a bare code like pt also matches pt-BR); when none of them
     *     exists the video's original caption language is used. Empty for always the
     *     original
     *   fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   cursor (string): pagination.next_cursor of the previous page, sent with the same
     *     other params: the next page of the same stored copy of the list, so a walk never
     *     skips or repeats a row when the cache refreshes or the site reorders. A cursor
     *     for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   max_age (integer): Serve a stored answer only when it was read at most this many
     *     seconds ago (0 to 86400); older, the site is read again. Without it a stored
     *     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
     *     refresh=true. Any other value is 400 invalid_max_age
     */
    public String transcripts(Map<String, Object> params) {
        return get("/transcripts", params);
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
     *   video_id (string): 11-character video id, or any youtube.com / youtu.be video
     *     URL
     *   fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   cursor (string): pagination.next_cursor of the previous page, sent with the same
     *     other params: the next page of the same stored copy of the list, so a walk never
     *     skips or repeats a row when the cache refreshes or the site reorders. A cursor
     *     for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   max_age (integer): Serve a stored answer only when it was read at most this many
     *     seconds ago (0 to 86400); older, the site is read again. Without it a stored
     *     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
     *     refresh=true. Any other value is 400 invalid_max_age
     */
    public String video(Map<String, Object> params) {
        return get("/video", params);
    }

    private static String first(String... values) {
        for (String value : values) {
            if (value != null && !value.isEmpty()) {
                return value;
            }
        }
        return "";
    }

    private String get(String path, Map<String, Object> params, String... required) {
        for (String name : required) {
            if (params.get(name) == null) {
                throw new IllegalArgumentException("Missing required parameter: " + name);
            }
        }
        StringBuilder query = new StringBuilder();
        for (Map.Entry<String, Object> entry : params.entrySet()) {
            if (entry.getValue() == null) {
                continue;
            }
            String token = "{" + entry.getKey() + "}";
            String text = URLEncoder.encode(String.valueOf(entry.getValue()), StandardCharsets.UTF_8);
            if (path.contains(token)) {
                path = path.replace(token, text.replace("+", "%20"));
            } else {
                query.append(query.length() == 0 ? "?" : "&")
                    .append(URLEncoder.encode(entry.getKey(), StandardCharsets.UTF_8))
                    .append("=")
                    .append(text);
            }
        }
        HttpRequest request = HttpRequest.newBuilder(URI.create(baseUrl + path + query))
            .timeout(Duration.ofSeconds(120))
            .header("Authorization", "Bearer " + apiKey)
            .header("Accept", "application/json")
            .header("User-Agent", "youtube-unofficial-sdk/0.1.0 (java)")
            .GET()
            .build();
        try {
            HttpResponse<String> response = http.send(request, HttpResponse.BodyHandlers.ofString());
            if (response.statusCode() >= 400) {
                throw new ApiError(response.statusCode(), response.body());
            }
            return response.body();
        } catch (IOException e) {
            throw new UncheckedIOException(e);
        } catch (InterruptedException e) {
            Thread.currentThread().interrupt();
            throw new IllegalStateException(e);
        }
    }
}
