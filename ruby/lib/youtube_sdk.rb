# frozen_string_literal: true

# Unofficial YouTube API client for Ruby.
# Not affiliated with YouTube. Endpoint reference: https://maviapi.com/apis/youtube

require "json"
require "net/http"
require "uri"

module YoutubeSdk
  VERSION = "0.1.0"
  DEMO_KEY = "mvk_test_playground_5f3c1a8d"

  # An error status answered by the API.
  class ApiError < StandardError
    attr_reader :status, :code

    def initialize(status, code, message)
      super("#{status} #{code}: #{message}")
      @status = status
      @code = code
    end
  end

  class Client
    # With no api_key it uses the MAVIAPI_API_KEY environment variable, then the
    # shared demo key.
    def initialize(api_key: nil, base_url: nil, timeout: 120)
      given = ->(*values) { values.find { |value| value && !value.empty? } }
      @api_key = given.call(api_key, ENV["MAVIAPI_API_KEY"], DEMO_KEY)
      root = given.call(base_url, ENV["MAVIAPI_BASE_URL"], "https://api.maviapi.com")
      @base_url = root.sub(%r{/+\z}, "") + "/v1/sites/youtube"
      @timeout = timeout
    end

    # Profile of a YouTube channel: id, title, handle, description, subscriber/video/view
    # counts, join date, country, external links, avatar, banner and keywords.
    #
    # Each successful request uses 5 credits.
    #
    # An answer is kept up to 6 hours and given again to the same request; `age` (or the
    # `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
    # `max_age=0` to read the site now.
    #
    # Parameters:
    #   channel (string): channel id (UC...), @handle, or channel URL
    #   fields (string): Row fields to keep in a list answer, comma separated (at most
    #     50). A dot reaches into an object, or into each object of an array (venue.city).
    #     A name no row has is a 400 that lists the fields a row has
    #   cursor (string): pagination.next_cursor of the previous page, sent with the same
    #     other params: the next page of the same stored copy of the list, so a walk never
    #     skips or repeats a row when the cache refreshes or the site reorders. A cursor
    #     for other params is 400 invalid_cursor; a copy that is gone is 410
    #     cursor_expired (start again without cursor)
    #   max_age (integer): Serve a stored answer only when it was read at most this many
    #     seconds ago (0 to 86400); older, the site is read again. Without it a stored
    #     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
    #     refresh=true. Any other value is 400 invalid_max_age
    def channel(**params)
      get("/channel", params, %w[])
    end

    # One page (~30) of a channel's uploads: videos, shorts, live streams or playlists,
    # each with id, url, title, views, published time, duration and thumbnail, plus
    # `next_page_token`.
    #
    # Each successful request uses 5 credits.
    #
    # An answer is kept up to 6 hours and given again to the same request; `age` (or the
    # `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
    # `max_age=0` to read the site now.
    #
    # Parameters:
    #   channel (string): channel id (UC...), @handle, or channel URL
    #   tab (string): videos, shorts, live or playlists
    #   sort (string): latest, popular or oldest (videos, shorts and live tabs)
    #   page_token (string): `next_page_token` from a previous call (other parameters
    #     are then ignored)
    #   fields (string): Row fields to keep in a list answer, comma separated (at most
    #     50). A dot reaches into an object, or into each object of an array (venue.city).
    #     A name no row has is a 400 that lists the fields a row has
    #   cursor (string): pagination.next_cursor of the previous page, sent with the same
    #     other params: the next page of the same stored copy of the list, so a walk never
    #     skips or repeats a row when the cache refreshes or the site reorders. A cursor
    #     for other params is 400 invalid_cursor; a copy that is gone is 410
    #     cursor_expired (start again without cursor)
    #   max_age (integer): Serve a stored answer only when it was read at most this many
    #     seconds ago (0 to 86400); older, the site is read again. Without it a stored
    #     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
    #     refresh=true. Any other value is 400 invalid_max_age
    def channel_videos(**params)
      get("/channel_videos", params, %w[])
    end

    # One page (~20) of comments on a video.
    #
    # Each comment has a replies_token that, passed back as page_token, lists that
    # comment's replies. The total comment count is returned on the first page. Use
    # next_page_token for the next page.
    #
    # Each successful request uses 5 credits.
    #
    # An answer is kept up to 6 hours and given again to the same request; `age` (or the
    # `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
    # `max_age=0` to read the site now.
    #
    # Parameters:
    #   video_id (string): 11-character video id or video URL
    #   sort (string): top or newest
    #   page_token (string): `next_page_token` or a comment's `replies_token` from a
    #     previous call (video_id/sort then ignored)
    #   fields (string): Row fields to keep in a list answer, comma separated (at most
    #     50). A dot reaches into an object, or into each object of an array (venue.city).
    #     A name no row has is a 400 that lists the fields a row has
    #   cursor (string): pagination.next_cursor of the previous page, sent with the same
    #     other params: the next page of the same stored copy of the list, so a walk never
    #     skips or repeats a row when the cache refreshes or the site reorders. A cursor
    #     for other params is 400 invalid_cursor; a copy that is gone is 410
    #     cursor_expired (start again without cursor)
    #   max_age (integer): Serve a stored answer only when it was read at most this many
    #     seconds ago (0 to 86400); older, the site is read again. Without it a stored
    #     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
    #     refresh=true. Any other value is 400 invalid_max_age
    def comments(**params)
      get("/comments", params, %w[])
    end

    # A playlist's details and one page (up to ~100) of its videos, in order.
    #
    # Returns next_page_token for the next page of videos.
    #
    # Each successful request uses 5 credits.
    #
    # An answer is kept up to 6 hours and given again to the same request; `age` (or the
    # `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
    # `max_age=0` to read the site now.
    #
    # Parameters:
    #   playlist_id (string): playlist id (PL..., UU..., OLAK...) or a playlist URL
    #   page_token (string): `next_page_token` from a previous call to get the next page
    #     of videos (playlist_id then ignored)
    #   fields (string): Row fields to keep in a list answer, comma separated (at most
    #     50). A dot reaches into an object, or into each object of an array (venue.city).
    #     A name no row has is a 400 that lists the fields a row has
    #   cursor (string): pagination.next_cursor of the previous page, sent with the same
    #     other params: the next page of the same stored copy of the list, so a walk never
    #     skips or repeats a row when the cache refreshes or the site reorders. A cursor
    #     for other params is 400 invalid_cursor; a copy that is gone is 410
    #     cursor_expired (start again without cursor)
    #   max_age (integer): Serve a stored answer only when it was read at most this many
    #     seconds ago (0 to 86400); older, the site is read again. Without it a stored
    #     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
    #     refresh=true. Any other value is 400 invalid_max_age
    def playlist(**params)
      get("/playlist", params, %w[])
    end

    # Search YouTube: one page (~20) of videos, shorts, channels and playlists for a
    # query.
    #
    # Returns next_page_token for the following page and estimated_results.
    #
    # Each successful request uses 5 credits.
    #
    # An answer is kept up to 6 hours and given again to the same request; `age` (or the
    # `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
    # `max_age=0` to read the site now.
    #
    # Parameters:
    #   query (string): search text
    #   type (string): all, video, short, channel, playlist or movie
    #   sort (string): relevance or popularity
    #   upload_date (string): any, today, week, month or year
    #   duration (string): any, short (under 3 min), medium (3-20 min) or long (over 20
    #     min)
    #   page_token (string): `next_page_token` from a previous call to get the next page
    #     (other parameters are then ignored)
    #   fields (string): Row fields to keep in a list answer, comma separated (at most
    #     50). A dot reaches into an object, or into each object of an array (venue.city).
    #     A name no row has is a 400 that lists the fields a row has
    #   cursor (string): pagination.next_cursor of the previous page, sent with the same
    #     other params: the next page of the same stored copy of the list, so a walk never
    #     skips or repeats a row when the cache refreshes or the site reorders. A cursor
    #     for other params is 400 invalid_cursor; a copy that is gone is 410
    #     cursor_expired (start again without cursor)
    #   max_age (integer): Serve a stored answer only when it was read at most this many
    #     seconds ago (0 to 86400); older, the site is read again. Without it a stored
    #     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
    #     refresh=true. Any other value is 400 invalid_max_age
    def search(**params)
      get("/search", params, %w[])
    end

    # Search YouTube and return one page of results (videos, shorts, channels, playlists)
    # in YouTube's own ranking, like /search, with cleaner fields.
    #
    # Every video and short row carries published_at, duration_seconds (null for a live
    # stream) and views (exact integer). Also returns next_page_token and
    # estimated_results. Invalid parameter values answer 400 naming the parameter.
    #
    # Each successful request uses 5 credits.
    #
    # An answer is kept up to 6 hours and given again to the same request; `age` (or the
    # `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
    # `max_age=0` to read the site now.
    #
    # Parameters:
    #   query (string): search text
    #   type (string): all, video (regular videos only: no shorts, channels or
    #     playlists), short, channel, playlist or movie. One of: all, video, short,
    #     channel, playlist, movie
    #   sort (string): relevance or popularity. One of: relevance, popularity
    #   upload_date (string): any, today, week, month or year. One of: any, today, week,
    #     month, year
    #   duration (string): any, short (under 4 min), medium (4-20 min) or long (over 20
    #     min), YouTube's own length buckets. One of: any, short, medium, long
    #   min_duration (integer): keep only videos/shorts at least this many seconds long
    #     (drops channels, playlists and live streams)
    #   max_duration (integer): keep only videos/shorts at most this many seconds long
    #     (drops channels, playlists and live streams)
    #   lang (string): ISO 639-1 language code (e.g. en, de, ja); results in that
    #     language are ranked first
    #   region (string): ISO 3166-1 alpha-2 country code (e.g. US, DE, JP) the search is
    #     run for
    #   page_token (string): `next_page_token` from a previous call; it carries that
    #     call's filters, so other parameters are ignored
    #   fields (string): Row fields to keep in a list answer, comma separated (at most
    #     50). A dot reaches into an object, or into each object of an array (venue.city).
    #     A name no row has is a 400 that lists the fields a row has
    #   cursor (string): pagination.next_cursor of the previous page, sent with the same
    #     other params: the next page of the same stored copy of the list, so a walk never
    #     skips or repeats a row when the cache refreshes or the site reorders. A cursor
    #     for other params is 400 invalid_cursor; a copy that is gone is 410
    #     cursor_expired (start again without cursor)
    #   max_age (integer): Serve a stored answer only when it was read at most this many
    #     seconds ago (0 to 86400); older, the site is read again. Without it a stored
    #     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
    #     refresh=true. Any other value is 400 invalid_max_age
    def search_parsed(**params)
      get("/search_parsed", params, %w[])
    end

    # YouTube search autocomplete suggestions for a partial query, as a list of strings
    # (up to ~10).
    #
    # Each successful request uses 5 credits.
    #
    # An answer is kept up to 6 hours and given again to the same request; `age` (or the
    # `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
    # `max_age=0` to read the site now.
    #
    # Parameters:
    #   query (string): partial search text
    #   max_age (integer): Serve a stored answer only when it was read at most this many
    #     seconds ago (0 to 86400); older, the site is read again. Without it a stored
    #     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
    #     refresh=true. Any other value is 400 invalid_max_age
    def search_suggestions(**params)
      get("/search_suggestions", params, %w[])
    end

    # The transcript (captions) of a video in one language, as timed rows of text.
    #
    # start and duration are in seconds. Also lists every caption language the video has
    # (languages, each with code, name and whether it is auto-generated). Human-made
    # captions are preferred over auto-generated ones in the same language. A video
    # without captions returns empty languages and rows.
    #
    # Each successful request uses 5 credits.
    #
    # An answer is kept up to 6 hours and given again to the same request; `age` (or the
    # `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
    # `max_age=0` to read the site now.
    #
    # Parameters:
    #   video_id (string): 11-character video id, or any youtube.com / youtu.be video
    #     URL
    #   lang (string): caption language code such as en, de or pt-BR (a bare code like
    #     pt also matches pt-BR); one of the video's `languages`. Omit for the video's own
    #     default caption language
    #   max_age (integer): Serve a stored answer only when it was read at most this many
    #     seconds ago (0 to 86400); older, the site is read again. Without it a stored
    #     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
    #     refresh=true. Any other value is 400 invalid_max_age
    def transcript(**params)
      get("/transcript", params, %w[])
    end

    # Transcripts of up to 20 videos in one call, in the order given.
    #
    # A video without captions, or that cannot be fetched, gives a row with id and error
    # (code is invalid_id, unavailable, no_transcript or fetch_failed) instead of failing
    # the call. Chapters come from the video description and are empty when it lists none.
    #
    # Each successful request uses 5 credits.
    #
    # An answer is kept up to 6 hours and given again to the same request; `age` (or the
    # `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
    # `max_age=0` to read the site now.
    #
    # Parameters:
    #   ids (string): comma-separated video ids or video URLs, at most 20 (duplicates
    #     are dropped)
    #   lang (string): comma-separated caption language codes in order of preference,
    #     such as `de,en` (a bare code like pt also matches pt-BR); when none of them
    #     exists the video's original caption language is used. Empty for always the
    #     original
    #   fields (string): Row fields to keep in a list answer, comma separated (at most
    #     50). A dot reaches into an object, or into each object of an array (venue.city).
    #     A name no row has is a 400 that lists the fields a row has
    #   cursor (string): pagination.next_cursor of the previous page, sent with the same
    #     other params: the next page of the same stored copy of the list, so a walk never
    #     skips or repeats a row when the cache refreshes or the site reorders. A cursor
    #     for other params is 400 invalid_cursor; a copy that is gone is 410
    #     cursor_expired (start again without cursor)
    #   max_age (integer): Serve a stored answer only when it was read at most this many
    #     seconds ago (0 to 86400); older, the site is read again. Without it a stored
    #     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
    #     refresh=true. Any other value is 400 invalid_max_age
    def transcripts(**params)
      get("/transcripts", params, %w[])
    end

    # Full details of one video, by video id or any YouTube video URL.
    #
    # Each successful request uses 5 credits.
    #
    # An answer is kept up to 6 hours and given again to the same request; `age` (or the
    # `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
    # `max_age=0` to read the site now.
    #
    # Parameters:
    #   video_id (string): 11-character video id, or any youtube.com / youtu.be video
    #     URL
    #   fields (string): Row fields to keep in a list answer, comma separated (at most
    #     50). A dot reaches into an object, or into each object of an array (venue.city).
    #     A name no row has is a 400 that lists the fields a row has
    #   cursor (string): pagination.next_cursor of the previous page, sent with the same
    #     other params: the next page of the same stored copy of the list, so a walk never
    #     skips or repeats a row when the cache refreshes or the site reorders. A cursor
    #     for other params is 400 invalid_cursor; a copy that is gone is 410
    #     cursor_expired (start again without cursor)
    #   max_age (integer): Serve a stored answer only when it was read at most this many
    #     seconds ago (0 to 86400); older, the site is read again. Without it a stored
    #     answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is
    #     refresh=true. Any other value is 400 invalid_max_age
    def video(**params)
      get("/video", params, %w[])
    end

    private

    def get(path, params, required)
      params = params.transform_keys(&:to_s)
      missing = required.find { |name| params[name].nil? }
      raise ArgumentError, "missing required parameter: #{missing}" if missing

      query = {}
      params.each do |name, value|
        next if value.nil?

        token = "{#{name}}"
        if path.include?(token)
          path = path.sub(token, URI.encode_www_form_component(value.to_s).gsub("+", "%20"))
        else
          query[name] = value.to_s
        end
      end
      uri = URI(@base_url + path)
      uri.query = URI.encode_www_form(query) unless query.empty?
      request = Net::HTTP::Get.new(uri)
      request["Authorization"] = "Bearer #{@api_key}"
      request["Accept"] = "application/json"
      request["User-Agent"] = "youtube-unofficial-sdk/0.1.0 (ruby)"
      response = Net::HTTP.start(uri.hostname, uri.port, use_ssl: uri.scheme == "https", read_timeout: @timeout) do |http|
        http.request(request)
      end
      data = begin
        JSON.parse(response.body.to_s)
      rescue JSON::ParserError
        nil
      end
      return data if response.is_a?(Net::HTTPSuccess)

      detail = data.is_a?(Hash) ? data : {}
      raise ApiError.new(response.code.to_i, detail["error"] || "http_error", detail["message"] || response.body.to_s[0, 200])
    end
  end
end
