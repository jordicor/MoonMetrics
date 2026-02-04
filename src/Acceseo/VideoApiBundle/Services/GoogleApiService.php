<?php

namespace Acceseo\VideoApiBundle\Services;

class GoogleApiService
{
	private $gclient;

	function __construct($appname, $developerkey)
	{
		$this->gclient = new \Google_Client();
		$this->gclient->setApplicationName($appname);
		$this->gclient->setDeveloperKey($developerkey);
	}
	public function getClient()
	{
		return $this->gclient;
	}
	public function getUploaderIdByName($name)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->channels->listChannels('id,contentDetails', array('forUsername' => $name,  'maxResults' => 1));
			$items = $ch->getItems();
			if(count($items) > 0  && $items[0] != null){
				return $items[0]->getContentDetails()->getGooglePlusUserId();
			} else {
				throw new \Exception("Can't find user on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getChannelIdByUploaderName($name)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->channels->listChannels('id,contentDetails', array('forUsername' => $name,  'maxResults' => 1));
			$items = $ch->getItems();
			if(count($items) > 0  && $items[0] != null){
				return $items[0]->getId();
			} else {
				throw new \Exception("Can't find user on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getChannelIdByTitle($channel_title)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->search->listsearch('id,snippet', array('q' => $channel_title,  'maxResults' => 1));
			$items = $ch->getItems();
			if(count($items) > 0  && $items[0] != null){
				return $items[0]->getSnippet()->getChannelId();
			} else {
				throw new \Exception("Can't find channel on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getChannelContentDetails($channel_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->channels->listChannels('contentDetails', array('id' => $channel_id));
			$items = $ch->getitems();
			if(count($items) > 0  && $items[0] != null){
				return $items[0]->getContentDetails();
			} else {
				throw new \Exception("Can't find channel on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getChannelRelatedPlaylistIdsBatch($channel_ids)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->channels->listChannels('id,contentDetails', array('id' => join(",", $channel_ids), 'fields' => 'pageInfo,items(id,contentDetails/relatedPlaylists)'));
			$items = $ch->getitems();
			if(count($items) > 0){
				$data = array();
				foreach ($items as $item) {
					if($item == null) continue;
					$d = array(
						'likes' => $item->getContentDetails()->getRelatedPlaylists()->getLikes(),
						'favorites' => $item->getContentDetails()->getRelatedPlaylists()->getFavorites(),
						'uploads' => $item->getContentDetails()->getRelatedPlaylists()->getUploads(),
					); 
					$data[$item['id']] = $d;
				}
				return $data;
			} else {
				throw new \Exception("Can't find channel on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getChannelPlaylists($channel_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$query =array(
				'channelId' => $channel_id,
			);
			$playlists = $yt->playlists->listPlaylists('id,snippet,contentDetails', $query);
			return $playlists;
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getUploadsPlaylistId($channel_id)
	{
		try {
			$cd = $this->getChannelContentDetails($channel_id);
			if($cd != null){
				return $cd->getRelatedPlaylists()->getUploads();				
			} else {
				throw new \Exception("Can't find channel on Youtube");
			}
		} catch (Exception $e) {
			return null;
		}
	}

	public function getPlaylist($playlist_id, $next_page_token = null, $max_results = 25)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$query =array(
				'playlistId' => $playlist_id,
				'maxResults' => $max_results
			);
			if($next_page_token != null){
				$query['pageToken'] = $next_page_token;
			}
			$pl = $yt->playlistItems->listPlaylistItems('id,snippet', $query);
			return $pl;
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getPlaylistIds($playlist_id, $next_page_token = null, $max_results = 25)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$query =array(
				'playlistId' => $playlist_id,
				'maxResults' => $max_results,
				'fields' => 'pageInfo,nextPageToken,items/snippet/resourceId/videoId'
			);
			if($next_page_token != null){
				$query['pageToken'] = $next_page_token;
			}
			$pl = $yt->playlistItems->listPlaylistItems('id,snippet', $query);
			return $pl;
		} catch (\Exception $e) {
			return null;
		}
	}

	public function getChannelSnippet($channel_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->channels->listChannels('snippet', array('id' => $channel_id));
			$items = $ch->getitems();
			if(count($items) > 0  && $items[0] != null){
				return $items[0]->getSnippet();
			} else {
				throw new \Exception("Can't find channel on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getChannelSnippetArray($channel_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->channels->listChannels('snippet', array('id' => $channel_id));
			$items = $ch->getItems();
			if(count($items) > 0  && $items[0] != null){
				$snippet = array(
					'description' => $items[0]->getSnippet()->getDescription(),
					'publishedAt' => $items[0]->getSnippet()->getPublishedAt(),
					'title' => $items[0]->getSnippet()->getTitle(),
					'thumbnail' =>  $items[0]->getSnippet()->getThumbnails()->getDefault()->getUrl()
				); 
				return $snippet;
			} else {
				throw new \Exception("Can't find channel on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getChannelStatistics($channel_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->channels->listChannels('statistics', array('id' => $channel_id));
			$items = $ch->getitems();
			if(count($items) > 0  && $items[0] != null){
				return $items[0]->getStatistics();
			} else {
				throw new \Exception("Can't find channel on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getChannelStatisticsArray($channel_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->channels->listChannels('statistics', array('id' => $channel_id));
			$items = $ch->getItems();
			if(count($items) > 0  && $items[0] != null){
				$statistics = array(
					'commentCount' =>$items[0]->getStatistics()->getCommentCount(),
					'hiddenSubscriberCount' =>$items[0]->getStatistics()->getHiddenSubscriberCount(),
					'subscriberCount' =>$items[0]->getStatistics()->getSubscriberCount(),
					'videoCount' =>$items[0]->getStatistics()->getVideoCount(),
					'viewCount' =>$items[0]->getStatistics()->getViewCount(),
				) ;
				return $statistics;
			} else {
				throw new \Exception("Can't find channel on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getChannelBrandingSettings($channel_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->channels->listChannels('brandingSettings', array('id' => $channel_id));
			$items = $ch->getitems();
			if(count($items) > 0  && $items[0] != null){
				return $items[0]->getBrandingSettings();
			} else {
				throw new \Exception("Can't find channel on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getChannelBrandingSettingsArray($channel_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->channels->listChannels('brandingSettings', array('id' => $channel_id));
			$items = $ch->getItems();
			if(count($items) > 0  && $items[0] != null){
				$branding = array(
					'bannerImage' =>$items[0]->getBrandingSettings()->getImage()->getBannerImageUrl(),
					'unsubscribedTrailer' =>$items[0]->getBrandingSettings()->getChannel()->getUnsubscribedTrailer(),
					'description' =>$items[0]->getBrandingSettings()->getChannel()->getDescription(),
					'keywords' =>$items[0]->getBrandingSettings()->getChannel()->getKeywords(),
					'showRelatedChannels' =>$items[0]->getBrandingSettings()->getChannel()->getShowRelatedChannels(),
					'showBrowseView' =>$items[0]->getBrandingSettings()->getChannel()->getShowBrowseView(),
					'featuredChannelsUrls' =>$items[0]->getBrandingSettings()->getChannel()->getFeaturedChannelsUrls(),
				) ;
				return $branding;
			} else {
				throw new \Exception("Can't find channel on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getVideoSnippet($video_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$v = $yt->videos->listVideos('snippet', array('id' => $video_id));
			$items = $v->getitems();
			if(count($items) > 0  && $items[0] != null){
				return $items[0]->getSnippet();
			} else {
				throw new \Exception("Can't find video on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getVideoSnippetArray($video_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->videos->listVideos('snippet', array('id' => $video_id));
			$items = $ch->getItems();
			if(count($items) > 0  && $items[0] != null){
				$snippet = array(
					'description' => $items[0]->getSnippet()->getDescription(),
					'publishedAt' => $items[0]->getSnippet()->getPublishedAt(),
					'title' => $items[0]->getSnippet()->getTitle(),
					'thumbnail' => $items[0]->getSnippet()->getThumbnails()->getDefault()->getUrl(),
					'channelId' => $items[0]->getSnippet()->getChannelId(),
				); 
				return $snippet;
			} else {
				throw new \Exception("Can't find video on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getVideoContentDetails($video_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$v = $yt->videos->listVideos('contentDetails', array('id' => $video_id));
			$items = $v->getitems();
			if(count($items) > 0  && $items[0] != null){
				return $items[0]->getContentDetails();
			} else {
				throw new \Exception("Can't find video on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getVideoContentDetailsArray($video_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->videos->listVideos('contentDetails', array('id' => $video_id));
			$items = $ch->getItems();
			if(count($items) > 0  && $items[0] != null){
				$contentDetails = array(
					'definition' => $items[0]->getContentDetails()->getDefinition(),
					'duration' => $items[0]->getContentDetails()->getDuration(),
				); 
				return $contentDetails;
			} else {
				throw new \Exception("Can't find video on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getVideoStatistics($video_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->videos->listVideos('statistics', array('id' => $video_id));
			$items = $ch->getitems();
			if(count($items) > 0  && $items[0] != null){
				return $items[0]->getStatistics();
			} else {
				throw new \Exception("Can't find video on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getVideoStatisticsArray($video_id)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$ch = $yt->videos->listVideos('statistics', array('id' => $video_id));
			$items = $ch->getItems();
			if(count($items) > 0  && $items[0] != null){
				$statistics = array(
					'commentCount' =>$items[0]->getStatistics()->getCommentCount(),
					'favoriteCount' =>$items[0]->getStatistics()->getFavoriteCount(),
					'likeCount' =>$items[0]->getStatistics()->getLikeCount(),
					'dislikeCount' =>$items[0]->getStatistics()->getDislikeCount(),
					'viewCount' =>$items[0]->getStatistics()->getViewCount(),
				) ;
				return $statistics;
			} else {
				throw new \Exception("Can't find video on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getExpandedUrl($shortened)
	{
		try{
			$url = 'http://goo.gl';
			if(strpos($shortened, $url) === 0){
				$shortener = new \Google_Service_Urlshortener($this->gclient);
				$expanded = $shortener->url->get($shortened);
				return $expanded->getLongUrl();
			}
			return $shortened;
		} catch (\Exception $e) {
			return $shortened;
		}
	}

	public function getVideoContentDetailsSnippetStatisticsBatchArray($video_ids)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$videos_data = $yt->videos->listVideos('contentDetails,snippet,statistics', array('id' => join(",",$video_ids)));
			$items = $videos_data->getItems();
			if(count($items) > 0){
				$data = array();
				foreach ($items as $item) {
					if($item == null) continue;
					$d = array(
						'definition' => $item->getContentDetails()->getDefinition(),
						'duration' => $item->getContentDetails()->getDuration(),
						'description' => $item->getSnippet()->getDescription(),
						'publishedAt' => $item->getSnippet()->getPublishedAt(),
						'title' => $item->getSnippet()->getTitle(),
						'thumbnail' => $item->getSnippet()->getThumbnails()->getDefault()->getUrl(),
						'channelId' => $item->getSnippet()->getChannelId(),
						'commentCount' =>$item->getStatistics()->getCommentCount(),
						'favoriteCount' =>$item->getStatistics()->getFavoriteCount(),
						'likeCount' =>$item->getStatistics()->getLikeCount(),
						'dislikeCount' =>$item->getStatistics()->getDislikeCount(),
						'viewCount' =>$item->getStatistics()->getViewCount(),
					); 
					$data[$item['id']] = $d;
				}
				return $data;
			} else {
				throw new \Exception("Can't find video on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getChannelSnippetStatisticsBrandingSettingsBatchArray($channel_ids)
	{
		try {
			$yt = new \Google_Service_YouTube($this->gclient);
			$channels_data = $yt->channels->listChannels('snippet,statistics,brandingSettings', array('id' => join(",",$channel_ids)));
			$items = $channels_data->getItems();
			if(count($items) > 0){
				$data = array();
				foreach ($items as $item) {
					if($item == null) continue;
					$d = array(
					'description' => $item->getSnippet()->getDescription(),
					'publishedAt' => $item->getSnippet()->getPublishedAt(),
					'title' => $item->getSnippet()->getTitle(),
					'thumbnail' =>  $item->getSnippet()->getThumbnails()->getDefault()->getUrl(),

					'commentCount' => $item->getStatistics()->getCommentCount(),
					'hiddenSubscriberCount' => $item->getStatistics()->getHiddenSubscriberCount(),
					'subscriberCount' => $item->getStatistics()->getSubscriberCount(),
					'videoCount' => $item->getStatistics()->getVideoCount(),
					'viewCount' => $item->getStatistics()->getViewCount(),

					'brandingSettings' => $item->getBrandingSettings(),
					); 
					$data[$item['id']] = $d;
				}
				return $data;
			} else {
				throw new \Exception("Can't find video on Youtube");
			}
		} catch (\Exception $e) {
			return null;
		}
	}
}
