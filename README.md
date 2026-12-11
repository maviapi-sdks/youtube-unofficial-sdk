# YouTube Unofficial SDK

Unofficial **YouTube API** client for Python, JavaScript/TypeScript, Go, PHP, Ruby, Java and C#. YouTube data as JSON: search videos, shorts, channels and playlists, video details and comments, channel profiles and uploads, playlist contents, and search suggestions.

- **10 endpoints**, each returning JSON, with one method per endpoint in every language.
- **Works with no setup.** With no key, a client uses a shared demo key (30 requests a minute and 300 a day per network).
- **Your own key lifts the limit.** [Create a free key](https://maviapi.com/sign-up?utm_source=github&utm_medium=readme&utm_campaign=sdk-youtube): a 7-day trial with 5,000 credits, no card.
- **Kept working.** The API is hosted by [maviapi](https://maviapi.com/apis/youtube?utm_source=github&utm_medium=readme&utm_campaign=sdk-youtube), which monitors it and repairs it when the website changes.

> This project is not affiliated with, endorsed by or sponsored by YouTube (youtube.com). All trademarks belong to their owners.

## Quick start

### Python

```bash
pip install "git+https://github.com/maviapi-sdks/youtube-unofficial-sdk#subdirectory=python"
```

```python
from youtube_sdk import YoutubeClient

client = YoutubeClient()  # or YoutubeClient("mvk_live_...")
result = client.search(query="python tutorial")
print(result)
```

### JavaScript / TypeScript

```bash
npm install github:maviapi-sdks/youtube-unofficial-sdk
```

```javascript
import { YoutubeClient } from "youtube-unofficial-sdk";

const client = new YoutubeClient(); // or new YoutubeClient({ apiKey: "mvk_live_..." })
const result = await client.search({ query: "python tutorial" });
console.log(result);
```

### Go

```bash
go get github.com/maviapi-sdks/youtube-unofficial-sdk
```

```go
package main

import (
	"context"
	"fmt"
	"log"

	youtube "github.com/maviapi-sdks/youtube-unofficial-sdk"
)

func main() {
	client := youtube.New("") // or youtube.New("mvk_live_...")
	result, err := client.Search(context.Background(), youtube.Params{"query": "python tutorial"})
	if err != nil {
		log.Fatal(err)
	}
	fmt.Println(string(result))
}
```

### PHP

```bash
composer config repositories.youtube-unofficial-sdk vcs https://github.com/maviapi-sdks/youtube-unofficial-sdk
composer require maviapi-sdks/youtube-unofficial-sdk:dev-main
```

```php
<?php

require 'vendor/autoload.php';

use YoutubeSdk\YoutubeClient;

$client = new YoutubeClient(); // or new YoutubeClient('mvk_live_...')
$result = $client->search(query: 'python tutorial');
print_r($result);
```

### Ruby

```ruby
# Gemfile
gem "youtube_sdk", git: "https://github.com/maviapi-sdks/youtube-unofficial-sdk", branch: "main"
```

```ruby
require "youtube_sdk"

client = YoutubeSdk::Client.new # or YoutubeSdk::Client.new(api_key: "mvk_live_...")
result = client.search(query: "python tutorial")
puts result
```

### Java

```xml
<!-- pom.xml: the JitPack repository, then the dependency -->
<repository>
  <id>jitpack.io</id>
  <url>https://jitpack.io</url>
</repository>

<dependency>
  <groupId>com.github.maviapi-sdks</groupId>
  <artifactId>youtube-unofficial-sdk</artifactId>
  <version>main-SNAPSHOT</version>
</dependency>
```

The client is one file with no dependencies, so you can also copy [`YoutubeClient.java`](java/src/main/java/com/maviapi/youtube/YoutubeClient.java) into your project.

```java
import com.maviapi.youtube.YoutubeClient;
import java.util.Map;

public class Example {
    public static void main(String[] args) {
        YoutubeClient client = new YoutubeClient(); // or new YoutubeClient("mvk_live_...")
        String json = client.search(Map.of("query", "python tutorial"));
        System.out.println(json);
    }
}
```

### C#

```bash
git clone https://github.com/maviapi-sdks/youtube-unofficial-sdk
dotnet add reference youtube-unofficial-sdk/csharp/YoutubeSdk.csproj
```

The client is one file with no dependencies, so you can also copy [`YoutubeClient.cs`](csharp/YoutubeClient.cs) into your project.

```csharp
using YoutubeSdk;

var client = new YoutubeClient(); // or new YoutubeClient("mvk_live_...")
var result = await client.SearchAsync(new Dictionary<string, object?> { ["query"] = "python tutorial" });
Console.WriteLine(result);
```

## Endpoints

| Endpoint | What it returns | Credits per call |
|---|---|---|
| [`GET /channel`](#get-channel) | Profile of a YouTube channel: id, title, handle, description, subscriber/video/view counts, join date, country, external links, avatar, banner and keywords. | 5 |
| [`GET /channel_videos`](#get-channel_videos) | One page (~30) of a channel's uploads: videos, shorts, live streams or playlists, each with id, url, title, views, published time, duration and thumbnail, plus `next_page_token`. | 5 |
| [`GET /comments`](#get-comments) | One page (~20) of comments on a video. | 5 |
| [`GET /playlist`](#get-playlist) | A playlist's details and one page (up to ~100) of its videos, in order. | 5 |
| [`GET /search`](#get-search) | Search YouTube: one page (~20) of videos, shorts, channels and playlists for a query. | 5 |
| [`GET /search_parsed`](#get-search_parsed) | Search YouTube and return one page of results (videos, shorts, channels, playlists) in YouTube's own ranking, like /search, with cleaner fields. | 5 |
| [`GET /search_suggestions`](#get-search_suggestions) | YouTube search autocomplete suggestions for a partial query, as a list of strings (up to ~10). | 5 |
| [`GET /transcript`](#get-transcript) | The transcript (captions) of a video in one language, as timed rows of text. | 5 |
| [`GET /transcripts`](#get-transcripts) | Transcripts of up to 20 videos in one call, in the order given. | 5 |
| [`GET /video`](#get-video) | Full details of one video, by video id or any YouTube video URL. | 5 |

Try each one in the browser on the [YouTube API page](https://maviapi.com/apis/youtube?utm_source=github&utm_medium=readme&utm_campaign=sdk-youtube).

## Authentication

A client takes the key you give it. With none, it reads the `MAVIAPI_API_KEY` environment variable, and then uses the shared demo key (30 requests a minute and 300 a day per network). To get your own, [sign up](https://maviapi.com/sign-up?utm_source=github&utm_medium=readme&utm_campaign=sdk-youtube) and create a key on the [keys page](https://maviapi.com/dashboard/keys). A successful request uses the credits its endpoint lists; a failed request is free. Plans are on the [pricing page](https://maviapi.com/pricing?utm_source=github&utm_medium=readme&utm_campaign=sdk-youtube).

## Errors

A request the API answers with an error status raises an `ApiError` (in Go, returns an `*Error`) with the HTTP status, a machine-readable code and a message. In Java it carries the status and the response body.

| Status | Code | Meaning |
|---|---|---|
| 400 | `bad_request` | A parameter is missing or cannot be used (`bad_request`), or, with the `x-maviapi-strict: 1` request header, a query param the operation does not take was sent (`unknown_param`, with the names in `params`). |
| 401 | `missing_api_key` | No API key was sent, or the key is invalid or revoked (`missing_api_key`, `invalid_api_key`). |
| 402 | `credit_limit_reached` | The plan's credits for this period are used up. |
| 403 | `account_banned` | The account that owns the key is suspended. |
| 410 | `cursor_expired` | The stored copy of the list this cursor walks is gone. Start the list again without cursor. |
| 429 | `rate_limited` | Too many requests for this key (`rate_limited`), or too many at once for its plan (`concurrency_limited`). Wait the number of seconds in `Retry-After`. |
| 502 | `scrape_failed` | The source site could not be read this time. Retrying later usually works. |

## Endpoint reference

Base URL: `https://api.maviapi.com/v1/sites/youtube`. API version 2026-12-05. The same contract is in [`openapi.json`](openapi.json).

### `GET /channel`

Profile of a YouTube channel: id, title, handle, description, subscriber/video/view counts, join date, country, external links, avatar, banner and keywords.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `channel` (Python, JavaScript/TypeScript, PHP, Ruby, Java) · `Channel` (Go) · `ChannelAsync` (C#)

Parameters:

- `channel` (string, optional): channel id (UC...), @handle, or channel URL. Example: `@mkbhd`.
- `fields` (string, optional): Row fields to keep in a list answer, comma separated (at most 50). A dot reaches into an object, or into each object of an array (venue.city). A name no row has is a 400 that lists the fields a row has.
- `cursor` (string, optional): pagination.next_cursor of the previous page, sent with the same other params: the next page of the same stored copy of the list, so a walk never skips or repeats a row when the cache refreshes or the site reorders. A cursor for other params is 400 invalid_cursor; a copy that is gone is 410 cursor_expired (start again without cursor).
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "channel_id": "UCBJycsmduvYEL83R_U4JriQ",
  "url": "https://www.youtube.com/channel/UCBJycsmduvYEL83R_U4JriQ",
  "title": "Marques Brownlee",
  "handle": "@mkbhd",
  "description": "MKBHD: Quality Tech Videos | YouTuber | Geek | Consumer Electronics | Tech Head | Internet Personality!\n\nbusiness@MKBHD.com\n\nNYC",
  "subscribers_text": "21.5M subscribers",
  "subscribers": 21500000,
  "video_count": 1871,
  "view_count": 5937108663,
  "joined": "Mar 21, 2008",
  "country": "United States",
  "links": [
    {
      "title": "Twitter",
      "url": "twitter.com/MKBHD"
    }
  ],
  "keywords": "MKBHD MarquesBrownlee Marques Brownlee",
  "is_family_safe": true,
  "avatar": "https://yt3.googleusercontent.com/qu4TmIaYUlS41-dJ9gZ7DUR3nilvmB5_11i6OKSdvNnBNiyOusZP1bMN6ICnuxtjFBb6ioKgRQ=s900-c-k-c0x00ffffff-no-rj",
  "banner": "https://yt3.googleusercontent.com/zi_48HwHU4s0Hnb6tZuvRzTfCPHrLEnrtIMDLzMauDEyDmURh9JZ4wrNd3lKr7m9uVnT4YjYKw=w2560-fcrop64=1,00005a57ffffa5a8-k-c0xffffffff-no-nd-rj",
  "rss_url": "https://www.youtube.com/feeds/videos.xml?channel_id=UCBJycsmduvYEL83R_U4JriQ",
  "pagination": {
    "count": 5,
    "has_more": false,
    "next_cursor": null
  },
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /channel_videos`

One page (~30) of a channel's uploads: videos, shorts, live streams or playlists, each with id, url, title, views, published time, duration and thumbnail, plus `next_page_token`.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `channel_videos` (Python, Ruby) · `channelVideos` (JavaScript/TypeScript, PHP, Java) · `ChannelVideos` (Go) · `ChannelVideosAsync` (C#)

Parameters:

- `channel` (string, optional): channel id (UC...), @handle, or channel URL. Example: `@mkbhd`.
- `tab` (string, optional): videos, shorts, live or playlists. Example: `videos`.
- `sort` (string, optional): latest, popular or oldest (videos, shorts and live tabs). Example: `latest`.
- `page_token` (string, optional): `next_page_token` from a previous call (other parameters are then ignored).
- `fields` (string, optional): Row fields to keep in a list answer, comma separated (at most 50). A dot reaches into an object, or into each object of an array (venue.city). A name no row has is a 400 that lists the fields a row has.
- `cursor` (string, optional): pagination.next_cursor of the previous page, sent with the same other params: the next page of the same stored copy of the list, so a walk never skips or repeats a row when the cache refreshes or the site reorders. A cursor for other params is 400 invalid_cursor; a copy that is gone is 410 cursor_expired (start again without cursor).
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "channel_id": "UCBJycsmduvYEL83R_U4JriQ",
  "channel_title": "Marques Brownlee",
  "tab": "videos",
  "sort": "latest",
  "items": [
    {
      "type": "video",
      "video_id": "ZvqYNSnsIDY",
      "url": "https://www.youtube.com/watch?v=ZvqYNSnsIDY",
      "title": "Welcome to MKBHQ! The Ultimate Video Studio Tour",
      "channel_name": "Marques Brownlee and The Studio",
      "channel_id": "UCBJycsmduvYEL83R_U4JriQ",
      "published": "7 days ago",
      "views_text": "4.9M views",
      "views": 4900000,
      "duration": "30:22",
      "duration_seconds": 1822,
      "thumbnail": "https://i.ytimg.com/vi/ZvqYNSnsIDY/hq720.jpg?sqp=-oaymwEnCNAFEJQDSFryq4qpAxkIARUAAIhCGAHYAQHiAQoIGBACGAY4AUAB&rs=AOn4CLAV8nFNCzR9vH0tq3y8DhEZYhrN8Q"
    }
  ],
  "next_page_token": "4qmFsgKzCxIYVUNCSnljc21kdXZZRUw4M1JfVTRKcmlRGpYLOGdhcUNCcW5DSHFrQ0RxaENBb2tObUprTnpVM1lUSXRNREF3TUMweU56UmtMVGxtTXpNdE5UZ3lOREk1WkRCaFpqUXdFdmdIUVdOV09GWmtWMDFaYmtkbVNVcFNMUzB6WTBkMFkxUm9kWGd0VVZSZlQwbGhNWGg1TFZGbVZGbzVMVlIzY3kxNmFYUXpTVVZaYzB0b1JUSTJNbGR0UzJadmFIcHBjRnBLZGtOcGVXVlZWVTlWWVUxNVgwUlFOV2x0UTNWTU5YZ3diVlJKZEZnMFgxOUtTa3RoU0hkNFFXSTRSbVJOWW1GcVNGRnJSR05EY3psTFNsQnJMV2d3Ym1sT1NGSlpUazg0YmxOTFJITlVaV3RvZFhOb2FYUmZkM2xETUVoQ1ZsODFhMlIxVTFKNWFIRnVVRkpQWkRWNlMxRjFNRXhGZUV0YU16RlVVblZLTVhKUGJrYzVXbHBIWldOV2NHTnBWR0pRYm1GQmN6aHJWMjF6YlV4UU5VbGpVMjQ1TjFSdlVrdGtjMFowVm5OelkyRkVWVUZNVDJsQmRrZENXVUYzVWtGZmJUWm5aM052WkZwUVIyNWxaVXBXTkRWcGRUTmljQzFRTWpORk1uTkpMV0o2ZVMxRFZETnBjVVl3WldsWlRqRjJhMnBFVlc5TmVXUkVhMFI0WVhZMFlVWm1PVGs1ZW13M2NUZG1NSFI2VGxOTGFWSTJYelpVWWtaSE9ETnhSSFpQTlhGb01YbEtVRXB4UXpoSWExaEtjRGxVU1VOdFdrWldUbDlPYzJzME1qWkJTMmhSZFc1Q2JHeE1YM1oxWlVGd2NFODBiR0pIUVZCU01Ha3pORzlCV0hvMllrdHBSVjlZV1dab2IzYzVObEJ4YkVGeE0xWTVlSGt5UlRCcVJXaGxlbWN4UkVaZlduZG1iRXQwY0d4elpHWnFjMDFhUW05RVpXSkhaRFUyU25oUFVIQmlTRmhxUVdWNllYTm5hSFJtZDBKdVMxZGZNelZpT1RFMGFUVjJVVkppY2xCUVVUWmljVGMyVnkxd1NFbHVRVVJMVjBaeWQzSnhWR3d4VTBkamRVdHhkR3BQY1dGRFJtNVdOVUpEY1dGd2FGWmpPRXB4TkVaalVtYzBWRmxhZFZOek0wcDZhbU4wZUhSbmF6aG1URjh3VGpOWFZWUm5jRmx6V0cxNVZYVnlNbkJSWVU1U1Zqa3RXV1JNVlVwaWExQlJXR2R1YlVFeFNqWm1UV1l4T1Y5NVYzTlphMUo0UzI5VWVsSm9UMUZ2U0V0VmNWWjBkM3BvVjFoUFZtTllUMXBQZWxSMFowUkhWVkkyVlZaSU9YUmxkRkEzV1dsc1pVaHRVSHB1UzJGM2RqRmFWVWhYYW5SWmFGY3dNWFptYkhoWGVqUmZObmRFZEVWdk9URndUbk4zTWtSWlFXVnNSbXBrUlY5dVgySkNRemxHVEZaQ1ltdFRWMmxwTldkdVJVUjVRMUJPT1VVMVYySkxRemhMTUU5VlJqWnVVRGxuU0cxVFpYSXhZazVSWldJNVdFZzFNak5VTUdJMFNqZDNRbVJ6TFhWd1VFVnBiMHR4VFZWWFNHMTZVbkUwZG10UldIRmFZMGRmVDNKNFZtWkxabVZFWWpkc05FeHVRV056VEVjM1J6RlhjbVJwU0hsaVRYcHVURUp0VjBwVWNYWk1lbmh5U2xSeVMyc3lWbFpqWXkxaFQxSlFPRmx6Y0dkNlowcHFXVzlGVURkSFJHSTJORFJYUld3d2EycDBRMDA0Wkdsc1dtaFBWMmR1VGxvd1NVUkhSbDgwZW5Gb1dXUkhjR1pxYTBWaWJGRktXVzB0TWxWYVRGZGhibmhtVjJGMFNGUm9NbGxzVm1aaVoxWlNUVTl6VldJemJEVm1aRkUlM0Q%3D",
  "pagination": {
    "count": 30,
    "has_more": true,
    "next_cursor": null
  },
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /comments`

One page (~20) of comments on a video.

Each comment has a replies_token that, passed back as page_token, lists that comment's replies. The total comment count is returned on the first page. Use next_page_token for the next page.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `comments` (Python, JavaScript/TypeScript, PHP, Ruby, Java) · `Comments` (Go) · `CommentsAsync` (C#)

Parameters:

- `video_id` (string, optional): 11-character video id or video URL. Example: `dQw4w9WgXcQ`.
- `sort` (string, optional): top or newest. Example: `top`.
- `page_token` (string, optional): `next_page_token` or a comment's `replies_token` from a previous call (video_id/sort then ignored).
- `fields` (string, optional): Row fields to keep in a list answer, comma separated (at most 50). A dot reaches into an object, or into each object of an array (venue.city). A name no row has is a 400 that lists the fields a row has.
- `cursor` (string, optional): pagination.next_cursor of the previous page, sent with the same other params: the next page of the same stored copy of the list, so a walk never skips or repeats a row when the cache refreshes or the site reorders. A cursor for other params is 400 invalid_cursor; a copy that is gone is 410 cursor_expired (start again without cursor).
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "video_id": "dQw4w9WgXcQ",
  "total_comments": 2463048,
  "comments": [
    {
      "comment_id": "UgwPwTibxdgqCHZxktd4AaABAg",
      "text": "My algebra teacher said that this was a link to the test answers",
      "published": "7 years ago",
      "is_reply": false,
      "author_name": "@bdr8823",
      "author_channel_id": "UCdi6tGxvFvTRGe-7dAn7m7w",
      "author_avatar": "https://yt3.ggpht.com/ytc/AIdro_kcDoQJUNDkDzTrA5kaF5ADVujN-6UcDjMP2Kydtw=s88-c-k-c0x00ffffff-no-rj",
      "author_is_verified": false,
      "author_is_creator": false,
      "likes_text": "74K",
      "likes": 74000,
      "replies": 742,
      "replies_token": "Eg0SC2RRdzR3OVdnWGNRGAYygwEaUBIaVWd3UHdUaWJ4ZGdxQ0haeGt0ZDRBYUFCQWciAggAKhhVQ3VBWEZrZ3N3MUw3eGFDZm5kNUpKT3cyC2RRdzR3OVdnWGNRQAFICoIBAggBQi9jb21tZW50LXJlcGxpZXMtaXRlbS1VZ3dQd1RpYnhkZ3FDSFp4a3RkNEFhQUJBZw%3D%3D"
    }
  ],
  "next_page_token": "Eg0SC2RRdzR3OVdnWGNRGAYygAMK1gJnZXRfcmFua2VkX3N0cmVhbXMtLUNxY0JDSUFFRlJlMzBUZ2FuQUVLbHdFSTJGOFFnQVFZQnlLTUFmc2otREF2MWpVc1ZMdmhiUS1QS2hOQ1I0VzVKZzJwbUhKUjUxOXEwZHVmNFBESWRpM2E1M0V4WUNxQ0VvU1ljeEM3SnNldndxVFhYelNYeXpCVlVpb1cydEpvOHkyXzZKdURJeXJEQ2pCMWdvaGdCdWctQmkxaU1YMXF3MUVHamRMQUpDaXVNaktUaFpDOEstcXJyS1BUUnVHZ3M4QmFzQjZmdkQ0TmpUUnFnRUtkSWhKNmtBczFHT2NERUJRU0JRaW9JQmdBRWdVSWlDQVlBQklGQ0lrZ0dBQVNCUWlISUJnQUVnVUloaUFZQUJJSENJUWdFQThZQVJJRkNNQWdHQUFTQlFpN0lCZ0FFZ2NJaFNBUUJSZ0JVQUJZQVEiESILZFF3NHc5V2dYY1EwAHgBKBRCEGNvbW1lbnRzLXNlY3Rpb24%3D",
  "pagination": {
    "count": 20,
    "has_more": true,
    "next_cursor": null
  },
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /playlist`

A playlist's details and one page (up to ~100) of its videos, in order.

Returns next_page_token for the next page of videos.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `playlist` (Python, JavaScript/TypeScript, PHP, Ruby, Java) · `Playlist` (Go) · `PlaylistAsync` (C#)

Parameters:

- `playlist_id` (string, optional): playlist id (PL..., UU..., OLAK...) or a playlist URL. Example: `PLBsP89CPrMeMV1oP42Zn2DrWpnFoSaufA`.
- `page_token` (string, optional): `next_page_token` from a previous call to get the next page of videos (playlist_id then ignored).
- `fields` (string, optional): Row fields to keep in a list answer, comma separated (at most 50). A dot reaches into an object, or into each object of an array (venue.city). A name no row has is a 400 that lists the fields a row has.
- `cursor` (string, optional): pagination.next_cursor of the previous page, sent with the same other params: the next page of the same stored copy of the list, so a walk never skips or repeats a row when the cache refreshes or the site reorders. A cursor for other params is 400 invalid_cursor; a copy that is gone is 410 cursor_expired (start again without cursor).
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "playlist_id": "PLBsP89CPrMeMV1oP42Zn2DrWpnFoSaufA",
  "url": "https://www.youtube.com/playlist?list=PLBsP89CPrMeMV1oP42Zn2DrWpnFoSaufA",
  "title": "Retro Tech",
  "description": "In Retro Tech, Marques Brownlee uncovers the origin and nostalgia of iconic tech..",
  "channel_name": "Marques Brownlee",
  "channel_id": "UCBJycsmduvYEL83R_U4JriQ",
  "video_count": 6,
  "views": 1129364,
  "thumbnail": "https://i9.ytimg.com/s_p/PLBsP89CPrMeMV1oP42Zn2DrWpnFoSaufA/landscape_maxresdefault.jpg?sqp=CNyzzdgGir7X7AMICI_G--4FEAE=&rs=AOn4CLCYnTnEs6_ZQYTi0UzOBk_XZL3n1A&v=1574888207&days_since_epoch=20792",
  "videos": [
    {
      "type": "video",
      "video_id": "kMtN9KJHn5Y",
      "url": "https://www.youtube.com/watch?v=kMtN9KJHn5Y",
      "title": "RETRO TECH: CAMCORDER",
      "channel_name": "Marques Brownlee",
      "channel_id": "UCBJycsmduvYEL83R_U4JriQ",
      "published": "7 years ago",
      "views_text": "9.3M views",
      "views": 9300000,
      "duration": "22:55",
      "duration_seconds": 1375,
      "thumbnail": "https://i.ytimg.com/vi/kMtN9KJHn5Y/hqdefault.jpg?sqp=-oaymwEnCNACELwBSFryq4qpAxkIARUAAIhCGAHYAQHiAQoIGBACGAY4AUAB&rs=AOn4CLAgVlRoHppgWo5CdYsH2JFKebs27Q"
    }
  ],
  "next_page_token": "4qmFsgJbEiRWTFBMQnNQODlDUHJNZU1WMW9QNDJabjJEcldwbkZvU2F1ZkEaDGtnRURDTGNMNEFzQpoCJFZMUExCc1A4OUNQck1lTVYxb1A0MlpuMkRyV3BuRm9TYXVmQQ%3D%3D",
  "pagination": {
    "count": 6,
    "has_more": true,
    "next_cursor": null
  },
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /search`

Search YouTube: one page (~20) of videos, shorts, channels and playlists for a query.

Returns next_page_token for the following page and estimated_results.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `search` (Python, JavaScript/TypeScript, PHP, Ruby, Java) · `Search` (Go) · `SearchAsync` (C#)

Parameters:

- `query` (string, optional): search text. Example: `python tutorial`.
- `type` (string, optional): all, video, short, channel, playlist or movie. Example: `all`.
- `sort` (string, optional): relevance or popularity. Example: `relevance`.
- `upload_date` (string, optional): any, today, week, month or year. Example: `any`.
- `duration` (string, optional): any, short (under 3 min), medium (3-20 min) or long (over 20 min). Example: `any`.
- `page_token` (string, optional): `next_page_token` from a previous call to get the next page (other parameters are then ignored).
- `fields` (string, optional): Row fields to keep in a list answer, comma separated (at most 50). A dot reaches into an object, or into each object of an array (venue.city). A name no row has is a 400 that lists the fields a row has.
- `cursor` (string, optional): pagination.next_cursor of the previous page, sent with the same other params: the next page of the same stored copy of the list, so a walk never skips or repeats a row when the cache refreshes or the site reorders. A cursor for other params is 400 invalid_cursor; a copy that is gone is 410 cursor_expired (start again without cursor).
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "query": "python tutorial",
  "estimated_results": 10044105,
  "results": [
    {
      "type": "video",
      "video_id": "ix9cRaBkVe0",
      "url": "https://www.youtube.com/watch?v=ix9cRaBkVe0",
      "title": "Python Full Course for free 🐍",
      "channel_name": "Bro Code",
      "channel_id": "UC4SVo0Ue36XCfOyb5Lh1viQ",
      "channel_handle": "@BroCodez",
      "published": "2 years ago",
      "duration": "12:00:00",
      "duration_seconds": 43200,
      "views_text": "13,845,123 views",
      "views": 13845123,
      "is_live": false,
      "description_snippet": "python #tutorial #beginners Python tutorial for beginners' full course 2024 *Learn Python in 1 HOUR* ...",
      "thumbnail": "https://i.ytimg.com/vi/ix9cRaBkVe0/hq720.jpg?sqp=-oaymwEnCNAFEJQDSFryq4qpAxkIARUAAIhCGAHYAQHiAQoIGBACGAY4AUAB&rs=AOn4CLDsLPZCX5PFS2a-Wng9IwGAduPqOQ"
    }
  ],
  "next_page_token": "EpQFEg9weXRob24gdHV0b3JpYWwagAVTQlNDQVF0cGVEbGpVbUZDYTFabE1JSUJJbEJNYzNsbGIySjZWM2hzTjNCdlREbEtWRlo1Ym1STFpUWXlhV1Z2VGkxTldqT0NBUXRtVjJwelpHaFNNM296WTRJQkMydHhkRVExWkhCdU9VTTRnZ0VpVUV4emVXVnZZbnBYZUd3M2IyMUViMFZaY25KbU0yOVlkbGg0WVRaTlVHZGxhNElCSWxCTUxXOXphVVU0TUZSbFZIUXlaRGxpWmxaNVZHbFlTa0V0VlZSSWJqWlhkMVdDQVF0TE5VdFdSVlV6WVdGbFVZSUJJbEJNV2xCYWNUQnlYMUphVDA5clZWRmlZWFE0VEhsUmFXa3pObU5LWmpKVFYxU0NBU0pRVEZScVVuWkViM3B5Wkd4NGFqVjNaMGcwY1d0MmQxTlBaRWhNVDBONE1UQm1nZ0VMWDNWUmNrb3dWR3RhYkdPQ0FTSlFUSFV3VjE4NWJFbEpPV0ZuZDJneFdHcFNkREkwTW5oSmNFaG9VRlF5Ykd4bmdnRUxOa2QxZVUxYUxXTlRla1dDQVNKUVRFZHFjR3hPUlZFeGFYUTRMVEJEYlc5c2FsTTFlV1ZXTFVkc1MxTlZSWFF3Z2dFTFNuTXdOVUk0V2pGcGRrV0NBUXR5Wm5OalZsTXdkblJpZDRJQkMxSnZYMDFUWTFSRVpsVTBnZ0VMZERod1VHUkxXWEJ2ZDBtQ0FTSlFURTVqWjE5R1ZqbHVOM0ZhUjJaR2JESkJUa2xmZWtsVGVrNXdNalUzVEhkdWdnRUxZakE1TTJGeFFWcHBVRldDQVF0V1MwMU5jVzlxZHpsUFdiSUJCZ29FQ0JRUUFnJTNEJTNEGIHg6BgiC3NlYXJjaC1mZWVk",
  "pagination": {
    "count": 15,
    "has_more": true,
    "next_cursor": null
  },
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /search_parsed`

Search YouTube and return one page of results (videos, shorts, channels, playlists) in YouTube's own ranking, like /search, with cleaner fields.

Every video and short row carries published_at, duration_seconds (null for a live stream) and views (exact integer). Also returns next_page_token and estimated_results. Invalid parameter values answer 400 naming the parameter.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `search_parsed` (Python, Ruby) · `searchParsed` (JavaScript/TypeScript, PHP, Java) · `SearchParsed` (Go) · `SearchParsedAsync` (C#)

Parameters:

- `query` (string, optional): search text. Example: `python tutorial`.
- `type` (string, optional): all, video (regular videos only: no shorts, channels or playlists), short, channel, playlist or movie. One of: `all`, `video`, `short`, `channel`, `playlist`, `movie`. Example: `all`.
- `sort` (string, optional): relevance or popularity. One of: `relevance`, `popularity`. Example: `relevance`.
- `upload_date` (string, optional): any, today, week, month or year. One of: `any`, `today`, `week`, `month`, `year`. Example: `any`.
- `duration` (string, optional): any, short (under 4 min), medium (4-20 min) or long (over 20 min), YouTube's own length buckets. One of: `any`, `short`, `medium`, `long`. Example: `any`.
- `min_duration` (integer, optional): keep only videos/shorts at least this many seconds long (drops channels, playlists and live streams).
- `max_duration` (integer, optional): keep only videos/shorts at most this many seconds long (drops channels, playlists and live streams).
- `lang` (string, optional): ISO 639-1 language code (e.g. en, de, ja); results in that language are ranked first. Example: `en`.
- `region` (string, optional): ISO 3166-1 alpha-2 country code (e.g. US, DE, JP) the search is run for. Example: `US`.
- `page_token` (string, optional): `next_page_token` from a previous call; it carries that call's filters, so other parameters are ignored.
- `fields` (string, optional): Row fields to keep in a list answer, comma separated (at most 50). A dot reaches into an object, or into each object of an array (venue.city). A name no row has is a 400 that lists the fields a row has.
- `cursor` (string, optional): pagination.next_cursor of the previous page, sent with the same other params: the next page of the same stored copy of the list, so a walk never skips or repeats a row when the cache refreshes or the site reorders. A cursor for other params is 400 invalid_cursor; a copy that is gone is 410 cursor_expired (start again without cursor).
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "query": "python tutorial",
  "estimated_results": 9903244,
  "results": [
    {
      "type": "video",
      "video_id": "ix9cRaBkVe0",
      "url": "https://www.youtube.com/watch?v=ix9cRaBkVe0",
      "title": "Python Full Course for free 🐍",
      "channel_name": "Bro Code",
      "channel_id": "UC4SVo0Ue36XCfOyb5Lh1viQ",
      "channel_handle": "@BroCodez",
      "published": "2 years ago",
      "published_at": "2024-08-20T06:00:54-07:00",
      "duration": "12:00:00",
      "duration_seconds": 43200,
      "views_text": "13,708,537 views",
      "views": 13708537,
      "is_live": false,
      "description_snippet": "python #tutorial #beginners Python tutorial for beginners' full course 2024 *Learn Python in 1 HOUR* ...",
      "thumbnail": "https://i.ytimg.com/vi/ix9cRaBkVe0/hq720.jpg?sqp=-oaymwEnCNAFEJQDSFryq4qpAxkIARUAAIhCGAHYAQHiAQoIGBACGAY4AUAB&rs=AOn4CLDsLPZCX5PFS2a-Wng9IwGAduPqOQ"
    }
  ],
  "next_page_token": "eyJjIjoiRXZJRUVnOXdlWFJvYjI0Z2RIVjBiM0pwWVd3YTNnUlRRbE5EUVZGMGNHVkViR3BWYlVaRFlURmFiRTFKU1VKRE1uUjRaRVZSTVZwSVFuVlBWVTAwWjJkRlRGZ3pWbEpqYTI5M1ZrZDBZV0pIVDBOQlUwcFJWRWhPTlZwWE9XbGxiR1EwWWtSa2QySXdkelZUYkZKWFpWYzFhMU15VlRKTmJXeHNZakEwZEZSV2IzcG5aMFZwVlVWNGVtVlhWblpaYm5CWVpVZDNNMkl5TVVWaU1GWmFZMjVLYlUweU9WbGtiR2cwV1ZSYVRsVkhaR3hoTkVsQ1F6TktiV015VGxkVmVrSXlaRWRLTTJkblJXbFZSWGQwWWpOT2NGSlVaM2RXUjFaVlpFUkthMDlYU20xV2JteFZZVlpvUzFGVE1WWldSV2gxVG14a00xWlpTVUpETTFFMFkwWkNhMU14YkhkaU0yUktaMmRGVEdJeFZrdGlNbmhUVGxkS1dVNXRaVU5CVVhSdFZqSndlbHBIYUZOTk0yOTZXVFJKUWtsc1FrMVhiRUpoWTFSQ2VWZ3hTbUZVTURseVZsWkdhVmxZVVRSVVNHeFNZVmRyZWs1dFRrdGFha3BVVmpGVFEwRlJkRXhPVlhSWFVsWlZlbGxYUm14VldVbENRM3BPYm1OSGJGTldlVEZxWlVjeGNtZG5SV2xWUlhoVllXeEtNbEpIT1RaamJWSnpaVWR2TVdReVpFbE9TRVp5Wkc1a1ZGUXlVa2xVUlRsRVpVUkZkMXB2U1VKSmJFSk5WakIwY1dGRmNEQmpWbHBDV1cwMWVGRnVhR3BhUjNCWFVqSmtWVTB6VmxkVmFrVjNXVzV3VlZKVlMwTkJVWE14VWxjMWQxUnJhM2xoVlU1aFVWbEpRa2xzUWsxa1ZFSllXSHBzYzFOVmF6VlpWMlF6WVVSR1dXRnNTakJOYWxGNVpVVnNkMU5IYUZGV1JFcHpZa2RsUTBGUmRFdGpla0V4VVdwb1lVMVhiREpTV1VsQ1EzcGFTR1JZYkU1WGFURnFWVE53Um1kblJVeFZiVGxtVkZaT2FsWkZVbTFXVkZONVFWRlpTMEpCWjFaRlFVa2xNMFFZZ2VEb0dDSUxjMlZoY21Ob0xXWmxaV1ElM0QiLCJmIjpbImFsbCIsbnVsbCxudWxsLCJlbiIsIlVTIl19",
  "pagination": {
    "count": 22,
    "has_more": true,
    "next_cursor": null
  },
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /search_suggestions`

YouTube search autocomplete suggestions for a partial query, as a list of strings (up to ~10).

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `search_suggestions` (Python, Ruby) · `searchSuggestions` (JavaScript/TypeScript, PHP, Java) · `SearchSuggestions` (Go) · `SearchSuggestionsAsync` (C#)

Parameters:

- `query` (string, optional): partial search text. Example: `python`.
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "query": "python",
  "suggestions": [
    "python"
  ],
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /transcript`

The transcript (captions) of a video in one language, as timed rows of text.

start and duration are in seconds. Also lists every caption language the video has (languages, each with code, name and whether it is auto-generated). Human-made captions are preferred over auto-generated ones in the same language. A video without captions returns empty languages and rows.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `transcript` (Python, JavaScript/TypeScript, PHP, Ruby, Java) · `Transcript` (Go) · `TranscriptAsync` (C#)

Parameters:

- `video_id` (string, optional): 11-character video id, or any youtube.com / youtu.be video URL. Example: `dQw4w9WgXcQ`.
- `lang` (string, optional): caption language code such as en, de or pt-BR (a bare code like pt also matches pt-BR); one of the video's `languages`. Omit for the video's own default caption language.
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "video_id": "dQw4w9WgXcQ",
  "title": "Rick Astley - Never Gonna Give You Up (Official Video) (4K Remaster)",
  "language": "en",
  "language_name": "English",
  "is_auto_generated": false,
  "languages": [
    {
      "code": "en",
      "name": "English",
      "is_auto_generated": false
    }
  ],
  "rows": [
    {
      "start": 1.36,
      "duration": 1.68,
      "text": "[♪♪♪]"
    }
  ],
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /transcripts`

Transcripts of up to 20 videos in one call, in the order given.

A video without captions, or that cannot be fetched, gives a row with id and error (code is invalid_id, unavailable, no_transcript or fetch_failed) instead of failing the call. Chapters come from the video description and are empty when it lists none.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `transcripts` (Python, JavaScript/TypeScript, PHP, Ruby, Java) · `Transcripts` (Go) · `TranscriptsAsync` (C#)

Parameters:

- `ids` (string, optional): comma-separated video ids or video URLs, at most 20 (duplicates are dropped). Example: `dQw4w9WgXcQ,jNQXAC9IVRw`.
- `lang` (string, optional): comma-separated caption language codes in order of preference, such as `de,en` (a bare code like pt also matches pt-BR); when none of them exists the video's original caption language is used. Empty for always the original. Example: `en`.
- `fields` (string, optional): Row fields to keep in a list answer, comma separated (at most 50). A dot reaches into an object, or into each object of an array (venue.city). A name no row has is a 400 that lists the fields a row has.
- `cursor` (string, optional): pagination.next_cursor of the previous page, sent with the same other params: the next page of the same stored copy of the list, so a walk never skips or repeats a row when the cache refreshes or the site reorders. A cursor for other params is 400 invalid_cursor; a copy that is gone is 410 cursor_expired (start again without cursor).
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "count": 2,
  "videos": [
    {
      "id": "dQw4w9WgXcQ",
      "title": "Rick Astley - Never Gonna Give You Up (Official Video) (4K Remaster)",
      "language": "en",
      "language_name": "English",
      "is_auto_generated": false,
      "segments": [
        {
          "start": 1.36,
          "duration": 1.68,
          "text": "[♪♪♪]"
        }
      ],
      "chapters": [
        null
      ]
    }
  ],
  "pagination": {
    "count": 2,
    "has_more": false,
    "next_cursor": null
  },
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /video`

Full details of one video, by video id or any YouTube video URL.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `video` (Python, JavaScript/TypeScript, PHP, Ruby, Java) · `Video` (Go) · `VideoAsync` (C#)

Parameters:

- `video_id` (string, optional): 11-character video id, or any youtube.com / youtu.be video URL. Example: `dQw4w9WgXcQ`.
- `fields` (string, optional): Row fields to keep in a list answer, comma separated (at most 50). A dot reaches into an object, or into each object of an array (venue.city). A name no row has is a 400 that lists the fields a row has.
- `cursor` (string, optional): pagination.next_cursor of the previous page, sent with the same other params: the next page of the same stored copy of the list, so a walk never skips or repeats a row when the cache refreshes or the site reorders. A cursor for other params is 400 invalid_cursor; a copy that is gone is 410 cursor_expired (start again without cursor).
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "video_id": "dQw4w9WgXcQ",
  "url": "https://www.youtube.com/watch?v=dQw4w9WgXcQ",
  "title": "Rick Astley - Never Gonna Give You Up (Official Video) (4K Remaster)",
  "description": "The official video for “Never Gonna Give You Up” by Rick Astley. \n\nNever: The Autobiography 📚 OUT NOW! \nFollow this link to get your copy and listen to Rick’s ‘Never’ playlist ❤️ #RickAstleyNever\nhttps://linktr.ee/rickastleynever\n\n“Never Gonna Give You Up” was a global smash on its release in July 1987, topping the charts in 25 countries including Rick’s native UK and the US Billboard Hot 100.  It also won the Brit Award for Best single in 1988. Stock Aitken and Waterman wrote and produced the track which was the lead-off single and lead track from Rick’s debut LP “Whenever You Need Somebody”.  The album was itself a UK number one and would go on to sell over 15 million copies worldwide.\n\nThe legendary video was directed by Simon West – who later went on to make Hollywood blockbusters such as Con Air, Lara Croft – Tomb Raider and The Expendables 2.  The video passed the 1bn YouTube views milestone on 28 July 2021.\n\nSubscribe to the official Rick Astley YouTube channel: https://RickAstley.lnk.to/YTSubID\n\nFollow Rick Astley:\nFacebook: https://RickAstley.lnk.to/FBFollowID \nTwitter: https://RickAstley.lnk.to/TwitterID \nInstagram: https://RickAstley.lnk.to/InstagramID \nWebsite: https://RickAstley.lnk.to/storeID \nTikTok: https://RickAstley.lnk.to/TikTokID\n\nListen to Rick Astley:\nSpotify: https://RickAstley.lnk.to/SpotifyID \nApple Music: https://RickAstley.lnk.to/AppleMusicID \nAmazon Music: https://RickAstley.lnk.to/AmazonMusicID \nDeezer: https://RickAstley.lnk.to/DeezerID \n\nLyrics:\nWe’re no strangers to love\nYou know the rules and so do I\nA full commitment’s what I’m thinking of\nYou wouldn’t get this from any other guy\n\nI just wanna tell you how I’m feeling\nGotta make you understand\n\nNever gonna give you up\nNever gonna let you down\nNever gonna run around and desert you\nNever gonna make you cry\nNever gonna say goodbye\nNever gonna tell a lie and hurt you\n\nWe’ve known each other for so long\nYour heart’s been aching but you’re too shy to say it\nInside we both know what’s been going on\nWe know the game and we’re gonna play it\n\nAnd if you ask me how I’m feeling\nDon’t tell me you’re too blind to see\n\nNever gonna give you up\nNever gonna let you down\nNever gonna run around and desert you\nNever gonna make you cry\nNever gonna say goodbye\nNever gonna tell a lie and hurt you\n\n#RickAstley #NeverGonnaGiveYouUp #WheneverYouNeedSomebody #OfficialMusicVideo",
  "channel_id": "UCuAXFkgsw1L7xaCfnd5JJOw",
  "channel_name": "Rick Astley",
  "channel_handle": "@RickAstleyYT",
  "channel_subscribers_text": "4.56M subscribers",
  "channel_subscribers": 4560000,
  "published": "2009-10-24T23:57:33-07:00",
  "upload_date": "2009-10-24T23:57:33-07:00",
  "duration_seconds": 213,
  "views": 1843794166,
  "likes": 19528634,
  "comments": 2400000,
  "category": "Music",
  "keywords": [
    "rick astley"
  ],
  "is_live_content": false,
  "is_live_now": false,
  "is_short": false,
  "is_family_safe": true,
  "is_unlisted": false,
  "available_countries_count": 249,
  "thumbnail": "https://i.ytimg.com/vi_webp/dQw4w9WgXcQ/maxresdefault.webp",
  "related": [
    {
      "type": "video",
      "video_id": "btPJPFnesV4",
      "url": "https://www.youtube.com/watch?v=btPJPFnesV4",
      "title": "Survivor - Eye Of The Tiger (Official HD Video)",
      "channel_name": "Survivor Band",
      "channel_id": "UCXM7w2wcZhqx_QIALeN8Ajg",
      "published": "17y ago",
      "views_text": "1.2B",
      "views": 1200000000,
      "duration": "4:05",
      "duration_seconds": 245,
      "thumbnail": "https://i.ytimg.com/vi/btPJPFnesV4/hqdefault.jpg?sqp=-oaymwEnCNACELwBSFryq4qpAxkIARUAAIhCGAHYAQHiAQoIGBACGAY4AUAB&rs=AOn4CLC2McqKQ7X-S-eV0dSKUpXaaPLWSw"
    }
  ],
  "pagination": {
    "count": 20,
    "has_more": false,
    "next_cursor": null
  },
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

## More

- [YouTube API page](https://maviapi.com/apis/youtube?utm_source=github&utm_medium=readme&utm_campaign=sdk-youtube): live examples and the changelog.
- [OpenAPI document](https://api.maviapi.com/v1/apis/youtube/openapi.json) and [Postman collection](https://api.maviapi.com/v1/apis/youtube/postman.json).
- [maviapi MCP server](https://maviapi.com/docs#mcp): the same API as tools for Claude, Cursor and other AI agents.
- [All maviapi APIs](https://maviapi.com/apis?utm_source=github&utm_medium=readme&utm_campaign=sdk-youtube). Need a website that is not there? [Ask for it](https://maviapi.com/?utm_source=github&utm_medium=readme&utm_campaign=sdk-youtube) and get an API for it.

Other unofficial SDKs: [A101](https://github.com/maviapi-sdks/a101-unofficial-sdk) · [Airbnb](https://github.com/maviapi-sdks/airbnb-unofficial-sdk) · [Amazon Türkiye](https://github.com/maviapi-sdks/amazon-tr-unofficial-sdk) · [Booking.com](https://github.com/maviapi-sdks/booking-unofficial-sdk) · [Brave Search](https://github.com/maviapi-sdks/search-brave-unofficial-sdk) · [Bubilet](https://github.com/maviapi-sdks/bubilet-unofficial-sdk) · [FlightList](https://github.com/maviapi-sdks/flightlist-unofficial-sdk) · [GetYourGuide](https://github.com/maviapi-sdks/getyourguide-unofficial-sdk) · [Google Maps](https://github.com/maviapi-sdks/google-maps-unofficial-sdk) · [Google Search](https://github.com/maviapi-sdks/google-search-unofficial-sdk) · [Hepsiburada](https://github.com/maviapi-sdks/hepsiburada-unofficial-sdk) · [Instagram](https://github.com/maviapi-sdks/instagram-unofficial-sdk) · [Kiwi.com](https://github.com/maviapi-sdks/kiwi-unofficial-sdk) · [Madrid Cultural Agenda](https://github.com/maviapi-sdks/madrid-cultural-agenda-unofficial-sdk) · [MarineTraffic](https://github.com/maviapi-sdks/marinetraffic-unofficial-sdk) · [Speedtest](https://github.com/maviapi-sdks/speedtest-unofficial-sdk) · [Trainline](https://github.com/maviapi-sdks/trainline-unofficial-sdk) · [Trendyol](https://github.com/maviapi-sdks/trendyol-unofficial-sdk) · [Tripadvisor](https://github.com/maviapi-sdks/tripadvisor-unofficial-sdk) · [Yemeksepeti](https://github.com/maviapi-sdks/yemeksepeti-unofficial-sdk)

## License

MIT. See [LICENSE](LICENSE).
