// Package youtube is an unofficial YouTube API client.
//
// YouTube data as JSON: search videos, shorts, channels and playlists, video details
// and comments, channel profiles and uploads, playlist contents, and search
// suggestions.
//
// Not affiliated with YouTube. Endpoint reference: https://maviapi.com/apis/youtube
package youtube

import (
	"context"
	"encoding/json"
	"fmt"
	"io"
	"net/http"
	"net/url"
	"os"
	"strings"
	"time"
)

const (
	Version = "0.1.0"
	// DemoKey is the shared demo key a client uses when it is given no key.
	DemoKey = "mvk_test_playground_5f3c1a8d"
)

// Params are an endpoint's parameters by name. Those named in the endpoint's
// path go there, the rest in the query string.
type Params map[string]any

// Error is an error status answered by the API.
type Error struct {
	Status  int
	Code    string
	Message string
}

func (e *Error) Error() string { return fmt.Sprintf("%d %s: %s", e.Status, e.Code, e.Message) }

// Client calls the YouTube API. Its fields may be changed after New.
type Client struct {
	APIKey     string
	BaseURL    string
	HTTPClient *http.Client
}

// New returns a client. With an empty apiKey it uses the MAVIAPI_API_KEY
// environment variable, then the shared demo key.
func New(apiKey string) *Client {
	if apiKey == "" {
		apiKey = os.Getenv("MAVIAPI_API_KEY")
	}
	if apiKey == "" {
		apiKey = DemoKey
	}
	root := os.Getenv("MAVIAPI_BASE_URL")
	if root == "" {
		root = "https://api.maviapi.com"
	}
	return &Client{
		APIKey:     apiKey,
		BaseURL:    strings.TrimRight(root, "/") + "/v1/sites/youtube",
		HTTPClient: &http.Client{Timeout: 120 * time.Second},
	}
}

// Channel: Profile of a YouTube channel: id, title, handle, description, subscriber/video/view
// counts, join date, country, external links, avatar, banner and keywords.
//
// Each successful request uses 5 credits.
//
// An answer is kept up to 6 hours and given again to the same request; `age` (or the
// `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
// `max_age=0` to read the site now.
//
// Parameters:
//
//   - channel (string): channel id (UC...), @handle, or channel URL
//   - fields (string): Row fields to keep in a list answer, comma separated (at most
//     50). A dot reaches into an object, or into each object of an array (venue.city).
//     A name no row has is a 400 that lists the fields a row has
//   - cursor (string): pagination.next_cursor of the previous page, sent with the same
//     other params: the next page of the same stored copy of the list, so a walk never
//     skips or repeats a row when the cache refreshes or the site reorders. A cursor
//     for other params is 400 invalid_cursor; a copy that is gone is 410
//     cursor_expired (start again without cursor)
//   - max_age (integer): Serve a stored answer only when it was read at most this many
//     seconds ago (0 to 86400); older, the site is read again. Without it a stored
//     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
//     refresh=true. Any other value is 400 invalid_max_age
func (c *Client) Channel(ctx context.Context, params Params) (json.RawMessage, error) {
	return c.get(ctx, "/channel", params)
}

// ChannelVideos: One page (~30) of a channel's uploads: videos, shorts, live streams or playlists,
// each with id, url, title, views, published time, duration and thumbnail, plus
// `next_page_token`.
//
// Each successful request uses 5 credits.
//
// An answer is kept up to 6 hours and given again to the same request; `age` (or the
// `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
// `max_age=0` to read the site now.
//
// Parameters:
//
//   - channel (string): channel id (UC...), @handle, or channel URL
//   - tab (string): videos, shorts, live or playlists
//   - sort (string): latest, popular or oldest (videos, shorts and live tabs)
//   - page_token (string): `next_page_token` from a previous call (other parameters
//     are then ignored)
//   - fields (string): Row fields to keep in a list answer, comma separated (at most
//     50). A dot reaches into an object, or into each object of an array (venue.city).
//     A name no row has is a 400 that lists the fields a row has
//   - cursor (string): pagination.next_cursor of the previous page, sent with the same
//     other params: the next page of the same stored copy of the list, so a walk never
//     skips or repeats a row when the cache refreshes or the site reorders. A cursor
//     for other params is 400 invalid_cursor; a copy that is gone is 410
//     cursor_expired (start again without cursor)
//   - max_age (integer): Serve a stored answer only when it was read at most this many
//     seconds ago (0 to 86400); older, the site is read again. Without it a stored
//     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
//     refresh=true. Any other value is 400 invalid_max_age
func (c *Client) ChannelVideos(ctx context.Context, params Params) (json.RawMessage, error) {
	return c.get(ctx, "/channel_videos", params)
}

// Comments: One page (~20) of comments on a video.
//
// Each comment has a replies_token that, passed back as page_token, lists that
// comment's replies. The total comment count is returned on the first page. Use
// next_page_token for the next page.
//
// Each successful request uses 5 credits.
//
// An answer is kept up to 6 hours and given again to the same request; `age` (or the
// `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
// `max_age=0` to read the site now.
//
// Parameters:
//
//   - video_id (string): 11-character video id or video URL
//   - sort (string): top or newest
//   - page_token (string): `next_page_token` or a comment's `replies_token` from a
//     previous call (video_id/sort then ignored)
//   - fields (string): Row fields to keep in a list answer, comma separated (at most
//     50). A dot reaches into an object, or into each object of an array (venue.city).
//     A name no row has is a 400 that lists the fields a row has
//   - cursor (string): pagination.next_cursor of the previous page, sent with the same
//     other params: the next page of the same stored copy of the list, so a walk never
//     skips or repeats a row when the cache refreshes or the site reorders. A cursor
//     for other params is 400 invalid_cursor; a copy that is gone is 410
//     cursor_expired (start again without cursor)
//   - max_age (integer): Serve a stored answer only when it was read at most this many
//     seconds ago (0 to 86400); older, the site is read again. Without it a stored
//     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
//     refresh=true. Any other value is 400 invalid_max_age
func (c *Client) Comments(ctx context.Context, params Params) (json.RawMessage, error) {
	return c.get(ctx, "/comments", params)
}

// Playlist: A playlist's details and one page (up to ~100) of its videos, in order.
//
// Returns next_page_token for the next page of videos.
//
// Each successful request uses 5 credits.
//
// An answer is kept up to 6 hours and given again to the same request; `age` (or the
// `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
// `max_age=0` to read the site now.
//
// Parameters:
//
//   - playlist_id (string): playlist id (PL..., UU..., OLAK...) or a playlist URL
//   - page_token (string): `next_page_token` from a previous call to get the next page
//     of videos (playlist_id then ignored)
//   - fields (string): Row fields to keep in a list answer, comma separated (at most
//     50). A dot reaches into an object, or into each object of an array (venue.city).
//     A name no row has is a 400 that lists the fields a row has
//   - cursor (string): pagination.next_cursor of the previous page, sent with the same
//     other params: the next page of the same stored copy of the list, so a walk never
//     skips or repeats a row when the cache refreshes or the site reorders. A cursor
//     for other params is 400 invalid_cursor; a copy that is gone is 410
//     cursor_expired (start again without cursor)
//   - max_age (integer): Serve a stored answer only when it was read at most this many
//     seconds ago (0 to 86400); older, the site is read again. Without it a stored
//     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
//     refresh=true. Any other value is 400 invalid_max_age
func (c *Client) Playlist(ctx context.Context, params Params) (json.RawMessage, error) {
	return c.get(ctx, "/playlist", params)
}

// Search: Search YouTube: one page (~20) of videos, shorts, channels and playlists for a
// query.
//
// Returns next_page_token for the following page and estimated_results.
//
// Each successful request uses 5 credits.
//
// An answer is kept up to 6 hours and given again to the same request; `age` (or the
// `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
// `max_age=0` to read the site now.
//
// Parameters:
//
//   - query (string): search text
//   - type (string): all, video, short, channel, playlist or movie
//   - sort (string): relevance or popularity
//   - upload_date (string): any, today, week, month or year
//   - duration (string): any, short (under 3 min), medium (3-20 min) or long (over 20
//     min)
//   - page_token (string): `next_page_token` from a previous call to get the next page
//     (other parameters are then ignored)
//   - fields (string): Row fields to keep in a list answer, comma separated (at most
//     50). A dot reaches into an object, or into each object of an array (venue.city).
//     A name no row has is a 400 that lists the fields a row has
//   - cursor (string): pagination.next_cursor of the previous page, sent with the same
//     other params: the next page of the same stored copy of the list, so a walk never
//     skips or repeats a row when the cache refreshes or the site reorders. A cursor
//     for other params is 400 invalid_cursor; a copy that is gone is 410
//     cursor_expired (start again without cursor)
//   - max_age (integer): Serve a stored answer only when it was read at most this many
//     seconds ago (0 to 86400); older, the site is read again. Without it a stored
//     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
//     refresh=true. Any other value is 400 invalid_max_age
func (c *Client) Search(ctx context.Context, params Params) (json.RawMessage, error) {
	return c.get(ctx, "/search", params)
}

// SearchParsed: Search YouTube and return one page of results (videos, shorts, channels, playlists)
// in YouTube's own ranking, like /search, with cleaner fields.
//
// Every video and short row carries published_at, duration_seconds (null for a live
// stream) and views (exact integer). Also returns next_page_token and
// estimated_results. Invalid parameter values answer 400 naming the parameter.
//
// Each successful request uses 5 credits.
//
// An answer is kept up to 6 hours and given again to the same request; `age` (or the
// `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
// `max_age=0` to read the site now.
//
// Parameters:
//
//   - query (string): search text
//   - type (string): all, video (regular videos only: no shorts, channels or
//     playlists), short, channel, playlist or movie. One of: all, video, short,
//     channel, playlist, movie
//   - sort (string): relevance or popularity. One of: relevance, popularity
//   - upload_date (string): any, today, week, month or year. One of: any, today, week,
//     month, year
//   - duration (string): any, short (under 4 min), medium (4-20 min) or long (over 20
//     min), YouTube's own length buckets. One of: any, short, medium, long
//   - min_duration (integer): keep only videos/shorts at least this many seconds long
//     (drops channels, playlists and live streams)
//   - max_duration (integer): keep only videos/shorts at most this many seconds long
//     (drops channels, playlists and live streams)
//   - lang (string): ISO 639-1 language code (e.g. en, de, ja); results in that
//     language are ranked first
//   - region (string): ISO 3166-1 alpha-2 country code (e.g. US, DE, JP) the search is
//     run for
//   - page_token (string): `next_page_token` from a previous call; it carries that
//     call's filters, so other parameters are ignored
//   - fields (string): Row fields to keep in a list answer, comma separated (at most
//     50). A dot reaches into an object, or into each object of an array (venue.city).
//     A name no row has is a 400 that lists the fields a row has
//   - cursor (string): pagination.next_cursor of the previous page, sent with the same
//     other params: the next page of the same stored copy of the list, so a walk never
//     skips or repeats a row when the cache refreshes or the site reorders. A cursor
//     for other params is 400 invalid_cursor; a copy that is gone is 410
//     cursor_expired (start again without cursor)
//   - max_age (integer): Serve a stored answer only when it was read at most this many
//     seconds ago (0 to 86400); older, the site is read again. Without it a stored
//     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
//     refresh=true. Any other value is 400 invalid_max_age
func (c *Client) SearchParsed(ctx context.Context, params Params) (json.RawMessage, error) {
	return c.get(ctx, "/search_parsed", params)
}

// SearchSuggestions: YouTube search autocomplete suggestions for a partial query, as a list of strings
// (up to ~10).
//
// Each successful request uses 5 credits.
//
// An answer is kept up to 6 hours and given again to the same request; `age` (or the
// `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
// `max_age=0` to read the site now.
//
// Parameters:
//
//   - query (string): partial search text
//   - max_age (integer): Serve a stored answer only when it was read at most this many
//     seconds ago (0 to 86400); older, the site is read again. Without it a stored
//     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
//     refresh=true. Any other value is 400 invalid_max_age
func (c *Client) SearchSuggestions(ctx context.Context, params Params) (json.RawMessage, error) {
	return c.get(ctx, "/search_suggestions", params)
}

// Transcript: The transcript (captions) of a video in one language, as timed rows of text.
//
// start and duration are in seconds. Also lists every caption language the video has
// (languages, each with code, name and whether it is auto-generated). Human-made
// captions are preferred over auto-generated ones in the same language. A video
// without captions returns empty languages and rows.
//
// Each successful request uses 5 credits.
//
// An answer is kept up to 6 hours and given again to the same request; `age` (or the
// `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
// `max_age=0` to read the site now.
//
// Parameters:
//
//   - video_id (string): 11-character video id, or any youtube.com / youtu.be video
//     URL
//   - lang (string): caption language code such as en, de or pt-BR (a bare code like
//     pt also matches pt-BR); one of the video's `languages`. Omit for the video's own
//     default caption language
//   - max_age (integer): Serve a stored answer only when it was read at most this many
//     seconds ago (0 to 86400); older, the site is read again. Without it a stored
//     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
//     refresh=true. Any other value is 400 invalid_max_age
func (c *Client) Transcript(ctx context.Context, params Params) (json.RawMessage, error) {
	return c.get(ctx, "/transcript", params)
}

// Transcripts: Transcripts of up to 20 videos in one call, in the order given.
//
// A video without captions, or that cannot be fetched, gives a row with id and error
// (code is invalid_id, unavailable, no_transcript or fetch_failed) instead of failing
// the call. Chapters come from the video description and are empty when it lists none.
//
// Each successful request uses 5 credits.
//
// An answer is kept up to 6 hours and given again to the same request; `age` (or the
// `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
// `max_age=0` to read the site now.
//
// Parameters:
//
//   - ids (string): comma-separated video ids or video URLs, at most 20 (duplicates
//     are dropped)
//   - lang (string): comma-separated caption language codes in order of preference,
//     such as `de,en` (a bare code like pt also matches pt-BR); when none of them
//     exists the video's original caption language is used. Empty for always the
//     original
//   - fields (string): Row fields to keep in a list answer, comma separated (at most
//     50). A dot reaches into an object, or into each object of an array (venue.city).
//     A name no row has is a 400 that lists the fields a row has
//   - cursor (string): pagination.next_cursor of the previous page, sent with the same
//     other params: the next page of the same stored copy of the list, so a walk never
//     skips or repeats a row when the cache refreshes or the site reorders. A cursor
//     for other params is 400 invalid_cursor; a copy that is gone is 410
//     cursor_expired (start again without cursor)
//   - max_age (integer): Serve a stored answer only when it was read at most this many
//     seconds ago (0 to 86400); older, the site is read again. Without it a stored
//     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
//     refresh=true. Any other value is 400 invalid_max_age
func (c *Client) Transcripts(ctx context.Context, params Params) (json.RawMessage, error) {
	return c.get(ctx, "/transcripts", params)
}

// Video: Full details of one video, by video id or any YouTube video URL.
//
// Each successful request uses 5 credits.
//
// An answer is kept up to 6 hours and given again to the same request; `age` (or the
// `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
// `max_age=0` to read the site now.
//
// Parameters:
//
//   - video_id (string): 11-character video id, or any youtube.com / youtu.be video
//     URL
//   - fields (string): Row fields to keep in a list answer, comma separated (at most
//     50). A dot reaches into an object, or into each object of an array (venue.city).
//     A name no row has is a 400 that lists the fields a row has
//   - cursor (string): pagination.next_cursor of the previous page, sent with the same
//     other params: the next page of the same stored copy of the list, so a walk never
//     skips or repeats a row when the cache refreshes or the site reorders. A cursor
//     for other params is 400 invalid_cursor; a copy that is gone is 410
//     cursor_expired (start again without cursor)
//   - max_age (integer): Serve a stored answer only when it was read at most this many
//     seconds ago (0 to 86400); older, the site is read again. Without it a stored
//     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
//     refresh=true. Any other value is 400 invalid_max_age
func (c *Client) Video(ctx context.Context, params Params) (json.RawMessage, error) {
	return c.get(ctx, "/video", params)
}

func (c *Client) get(ctx context.Context, path string, params Params, required ...string) (json.RawMessage, error) {
	for _, name := range required {
		if params[name] == nil {
			return nil, fmt.Errorf("missing required parameter: %s", name)
		}
	}
	query := url.Values{}
	for name, value := range params {
		if value == nil {
			continue
		}
		text := fmt.Sprint(value)
		if token := "{" + name + "}"; strings.Contains(path, token) {
			path = strings.ReplaceAll(path, token, url.PathEscape(text))
		} else {
			query.Set(name, text)
		}
	}
	target := c.BaseURL + path
	if len(query) > 0 {
		target += "?" + query.Encode()
	}
	req, err := http.NewRequestWithContext(ctx, http.MethodGet, target, nil)
	if err != nil {
		return nil, err
	}
	req.Header.Set("Authorization", "Bearer "+c.APIKey)
	req.Header.Set("Accept", "application/json")
	req.Header.Set("User-Agent", "youtube-unofficial-sdk/0.1.0 (go)")
	res, err := c.HTTPClient.Do(req)
	if err != nil {
		return nil, err
	}
	defer res.Body.Close()
	body, err := io.ReadAll(res.Body)
	if err != nil {
		return nil, err
	}
	if res.StatusCode >= 400 {
		failure := &Error{Status: res.StatusCode, Code: "http_error", Message: string(body)}
		var detail struct{ Error, Message string }
		if json.Unmarshal(body, &detail) == nil && detail.Error != "" {
			failure.Code, failure.Message = detail.Error, detail.Message
		}
		return nil, failure
	}
	return body, nil
}
