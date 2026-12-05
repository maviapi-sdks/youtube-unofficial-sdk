// Unofficial YouTube API client for JavaScript and TypeScript.
// Not affiliated with YouTube. Endpoint reference: https://maviapi.com/apis/youtube

export const DEMO_KEY = "mvk_test_playground_5f3c1a8d";

/** An error status answered by the API. */
export class ApiError extends Error {
  constructor(status, code, message) {
    super(`${status} ${code}: ${message}`);
    this.name = "ApiError";
    this.status = status;
    this.code = code;
  }
}

export class YoutubeClient {
  /**
   * With no apiKey it uses the MAVIAPI_API_KEY environment variable, then the
   * shared demo key.
   */
  constructor({ apiKey, baseUrl, timeout = 120_000, fetch: fetcher } = {}) {
    const env = globalThis.process?.env ?? {};
    this.apiKey = apiKey || env.MAVIAPI_API_KEY || DEMO_KEY;
    let root = baseUrl || env.MAVIAPI_BASE_URL || "https://api.maviapi.com";
    while (root.endsWith("/")) root = root.slice(0, -1);
    this.baseUrl = root + "/v1/sites/youtube";
    this.timeout = timeout;
    this.fetch = fetcher ?? ((...args) => globalThis.fetch(...args));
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
   */
  channel(params = {}) {
    return this.request("/channel", params, []);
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
   */
  channelVideos(params = {}) {
    return this.request("/channel_videos", params, []);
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
   */
  comments(params = {}) {
    return this.request("/comments", params, []);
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
   */
  playlist(params = {}) {
    return this.request("/playlist", params, []);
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
   */
  search(params = {}) {
    return this.request("/search", params, []);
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
   */
  searchParsed(params = {}) {
    return this.request("/search_parsed", params, []);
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
   */
  searchSuggestions(params = {}) {
    return this.request("/search_suggestions", params, []);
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
   */
  transcript(params = {}) {
    return this.request("/transcript", params, []);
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
   */
  transcripts(params = {}) {
    return this.request("/transcripts", params, []);
  }

  /**
   * Full details of one video, by video id or any YouTube video URL.
   *
   * Each successful request uses 5 credits.
   *
   * An answer is kept up to 6 hours and given again to the same request; `age` (or the
   * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
   * `max_age=0` to read the site now.
   */
  video(params = {}) {
    return this.request("/video", params, []);
  }

  /** GET one endpoint path. Parameters named in the path go there, the rest in the query. */
  async request(path, params = {}, required = []) {
    for (const name of required) {
      if (params[name] == null) throw new TypeError(`Missing required parameter: ${name}`);
    }
    const query = new URLSearchParams();
    for (const [name, value] of Object.entries(params)) {
      if (value == null) continue;
      const token = `{${name}}`;
      if (path.includes(token)) path = path.replace(token, encodeURIComponent(String(value)));
      else query.set(name, String(value));
    }
    const search = query.toString();
    const response = await this.fetch(this.baseUrl + path + (search ? `?${search}` : ""), {
      headers: {
        Authorization: `Bearer ${this.apiKey}`,
        Accept: "application/json",
        "User-Agent": "youtube-unofficial-sdk/0.1.0 (javascript)",
      },
      signal: AbortSignal.timeout(this.timeout),
    });
    const text = await response.text();
    let body = null;
    try {
      body = JSON.parse(text);
    } catch {}
    if (!response.ok) {
      throw new ApiError(response.status, body?.error ?? "http_error", body?.message ?? text.slice(0, 200));
    }
    return body;
  }
}
