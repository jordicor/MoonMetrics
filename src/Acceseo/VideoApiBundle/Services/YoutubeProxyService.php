<?php

namespace Acceseo\VideoApiBundle\Services;
use Acceseo\MoonmetricsBundle\Entity\Channel;
use Acceseo\MoonmetricsBundle\Entity\ChannelStatistics;
use Acceseo\MoonmetricsBundle\Entity\Video;
use Acceseo\MoonmetricsBundle\Entity\VideoStatistics;
use Acceseo\MoonmetricsBundle\Entity\Platform;
use Acceseo\MoonmetricsBundle\Entity\Uploader;
use Acceseo\VideoApiBundle\Event\ChannelDiscoveryEvent;

class YoutubeProxyService
{
	private $api;
	private $utils;
	private $em;
	private $ed;
	private $rank;

	function __construct($api, $utils, $em, $ed, $rank)
	{
		$this->api = $api;
		$this->utils = $utils;
		$this->em = $em;
		$this->ed = $ed;
		$this->rank = $rank;
	}

	public function getChannelIdByTitle($channel_title)
	{
		$entity = $this->getChannelEntityByTitle($channel_title);
		
		try {
			if(!$entity){
				throw new \Exception("Can't find channel on Youtube");
			}
		} catch (Exception $e) {
			return null;
		}
		return $entity->getPlatformChannelId();
	}

	public function getChannelSnippetArray($channel_id, $fresh=false)
	{
		$entity = $this->getChannelEntityById($channel_id);
		try {
			if(!$entity){
				throw new \Exception("Can't find channel on Youtube");
			}
			if($fresh){
				$snippetArray = $this->api->getChannelSnippetArray($entity->getPlatformChannelId());
				if($snippetArray == null){
					throw new \Exception("Can't find channel on Youtube");
				}
				$canonical_title_api = $this->utils->strToCanonical($snippetArray['title']);
				$entity->setTitle($snippetArray['title']);
				$entity->setCanonicalTitle($canonical_title_api);
				$entity->setDescription($snippetArray['description']);
				$entity->setThumbnail($snippetArray['thumbnail']);
				$entity->setLastScrapped(new \DateTime(date('Y-m-d H:i:s')));
				$this->em->persist($entity);
				$this->em->flush();
			}
		} catch (\Exception $e) {
			return null;
		}
		return $entity->getSnippetArray();
	}
	public function getLatestChannelStatisticsArray($channel_id, $fresh=false)
	{
		$channel = $this->getChannelEntityById($channel_id);
		try {
			if (!$channel) {
				throw new \Exception("Can't find channel on Youtube");
			}
			if($fresh || !$channel->getLatestChannelStatistics()){
				$statisticsArray = $this->api->getChannelStatisticsArray($channel->getPlatformChannelId());
				if($statisticsArray == null){
					throw new \Exception("Can't find channel on Youtube");
				}
				$statistics = new ChannelStatistics();
				$statistics->setChannel($channel);
				$statistics->setCommentCount($statisticsArray['commentCount']);
				$statistics->setHiddenSubscriberCount($statisticsArray['hiddenSubscriberCount']);
				$statistics->setSubscriberCount($statisticsArray['subscriberCount']);
				$statistics->setVideoCount($statisticsArray['videoCount']);
				$statistics->setViewCount($statisticsArray['viewCount']);
				$channel->setLastScrapped(new \DateTime(date('Y-m-d H:i:s')));
				$channel->addChannelStatistic($statistics);
				$this->em->persist($statistics);
				$this->em->persist($channel);
				$this->em->flush();
				$rankStats = array(
					'channel_id' => $channel->getId(),
					'subscriber_count' => $statistics->getSubscriberCount(), 
					'view_count' => $statistics->getViewCount()
				);
				$this->rank->add(array($rankStats));
			}
		} catch (\Exception $e) {
			return null;
		}
		return $channel->getLatestChannelStatistics()->getStatisticsArray();
	}
	public function getAllPlaylistItems($playlist_id, $force=false)
	{
		$video_ids = array();
		$videos = array();
		$step = 25;
		$next_page_token = null;
		$total_videos = PHP_INT_MAX;
		try {
			for($i = 0; $i < $total_videos && ($next_page_token != null || $i == 0); $i += $step ){
				$response = $this->api->getPlaylistIds($playlist_id, $next_page_token, $step);
				$next_page_token = $response->getNextPageToken();
				foreach ($response->getItems() as $video) {
					array_push($video_ids, $video->snippet->resourceId->videoId);
				}
				$total_videos = $response->getPageInfo()->getTotalResults();
			}
			foreach ($video_ids as $video) {
				array_push($videos, $this->indexVideo($video, $force));
			}
			return $videos;
		} catch (Exception $e) {
			return null;
		}
	}
	public function getPlaylistItemsIds($playlist_id)
	{
		$video_ids = array();
		$step = 25;
		$next_page_token = null;
		$total_videos = PHP_INT_MAX;
		try {
			for($i = 0; $i < $total_videos && ($next_page_token != null || $i == 0); $i += $step ){
				$response = $this->api->getPlaylistIds($playlist_id, $next_page_token, $step);
				$next_page_token = $response->getNextPageToken();
				foreach ($response->getItems() as $video) {
					array_push($video_ids, $video->snippet->resourceId->videoId);
				}
				$total_videos = $response->getPageInfo()->getTotalResults();
			}
			return $video_ids;
		} catch (Exception $e) {
			return null;
		}
	}
	/**
	 * Utilizar la primera vez en la que se quieran indexar todos los videos de un canal
	 */
	public function getAllChannelVideos($channel_id, $force=false)
	{
		try {
			$upid = $this->api->getUploadsPlaylistId($channel_id);
			//return $this->getAllPlaylistItems($upid, $force);
			return $this->getAllPlaylistItemsBatch($upid);
		} catch (\Exception $e) {
			return array();
		}
	}
	public function getAllChannelVideosIds($channel_id)
	{
		try {
			$upid = $this->api->getUploadsPlaylistId($channel_id);
			return $this->getPlaylistItemsIds($upid);
		} catch (\Exception $e) {
			return array();
		}
	}
	public function getChannelUploadsPlaylistIdsBatch($channel_ids)
	{
		$data = $this->api->getChannelRelatedPlaylistIdsBatch($channel_ids);
		$upids = array();
		foreach ($data as $d) {
			$upids[] = $d['uploads'];
		}
		return $upids;
	}

	public function getVideoSnippetArray($video_id, $fresh=false)
	{
		$entity = $this->getVideoEntity($video_id);
		
		try {
			if(!$entity){
				throw new \Exception("Can't find video on Youtube");
			}
			if($fresh){
				$snippetArray = $this->api->getVideoSnippetArray($entity->getPlatformVideoId());
				if($snippetArray == null){
					throw new \Exception("Can't find video on Youtube");
				}
				$entity->setTitle($snippetArray['title']);
				$entity->setDescription($snippetArray['description']);
				$entity->setThumbnail($snippetArray['thumbnail']);
				$entity->setLastScrapped(new \DateTime(date('Y-m-d H:i:s')));
				$this->em->persist($entity);
				$this->em->flush();
			}
		} catch (\Exception $e) {
			return null;
		}
		return $entity->getSnippetArray();
	}
	public function getVideoContentDetailsArray($video_id, $fresh=false)
	{
		$entity = $this->getVideoEntity($video_id);
		
		try {
			if(!$entity){
				throw new \Exception("Can't find video on Youtube");
			}
			if($fresh){
				$contentDetails = $this->api->getVideoContentDetailsArray($video_id);
				if($contentDetails == null){
					throw new \Exception("Can't find video on Youtube");
				}
				$entity->setDuration($contentDetails['duration']);
				$entity->setDefinition($contentDetails['definition']);
				$entity->setLastScrapped(new \DateTime(date('Y-m-d H:i:s')));
				$this->em->persist($entity);
				$this->em->flush();
			}
		} catch (\Exception $e) {
			return null;
		}
		return $entity->getContentDetailsArray();
	}

	public function getLatestVideoStatisticsArray($video_id, $fresh=false)
	{
		$video = $this->getVideoEntity($video_id);
		try {
			if(!$video){
				throw new \Exception("Can't find video on Youtube");
			}
			if($fresh){
				$statisticsArray = $this->api->getVideoStatisticsArray($video_id);
				if($statisticsArray == null){
					throw new \Exception("Can't find video on Youtube");
				}
				$statistics = new VideoStatistics();
				$statistics->setVideo($video);
				$statistics->setCommentCount($statisticsArray['commentCount']);
				$statistics->setFavoriteCount($statisticsArray['favoriteCount']);
				$statistics->setLikeCount($statisticsArray['likeCount']);
				$statistics->setDislikeCount($statisticsArray['dislikeCount']);
				$statistics->setViewCount($statisticsArray['viewCount']);
				$video->setLastScrapped(new \DateTime(date('Y-m-d H:i:s')));
				$video->addVideoStatistic($statistics);
				$this->em->persist($statistics);
				$this->em->persist($video);
				$this->em->flush();
			}
		} catch (\Exception $e) {
			return null;
		}
		return $video->getLatestVideoStatistics()->getStatisticsArray();
	}

	public function getChannelEntityByTitle($channel_title)
	{
		$canonical_title = $this->utils->strToCanonical($channel_title);
		$entity = $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->findOneBy(array('canonical_title' => $canonical_title));
		if(!$entity){
			$entity = $this->indexChannelByTitle($channel_title);
		}
		return $entity;
	}
	public function getChannelEntityById($channel_id)
	{
		$entity = $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->findOneBy(array('platform_channel_id' => $channel_id));
		if(!$entity){
			$entity = $this->indexChannelById($channel_id);
		}
		return $entity;
	}
	public function getChannelEntityByUploaderName($uploader)
	{
		$canonical_uploader_name = $this->utils->strToCanonical($uploader);
		$uploader_entity = $this->em->getRepository('AcceseoMoonmetricsBundle:Uploader')->findOneBy(array('canonical_username' => $canonical_uploader_name));
		if($uploader_entity){
			$entity =  $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->findOneBy(array('uploader' => $uploader_entity->getId()));
			if(!$entity){
				$entity = $this->indexChannelByUploaderName($uploader);
			}
		} else {
			$entity = $this->indexChannelByUploaderName($uploader);
		}
		return $entity;
	}
	public function getChannelEntity($q) //by query
	{
		$entity = null;
		if(strlen($q) == 24 && substr($q, 0, 2) == 'UC'){
			$entity = $this->getChannelEntityById($q);
		}
		if($entity == null){
			$entity = $this->getChannelEntityByUploaderName($q);
		}
		if($entity == null){
			$entity = $this->getChannelEntityByTitle($q);
		}
		return $entity;
	}
	public function indexUploader($uploader, $force=false)
	{
		$canonical_name = $this->utils->strToCanonical($uploader);
		$entity = $this->em->getRepository('AcceseoMoonmetricsBundle:Uploader')->findOneBy(array('canonical_username' => $canonical_name));
		if(!$entity || $force){
			try {
				$uploader_id = $this->api->getUploaderIdByName($canonical_name);
				if($uploader_id == null){
					throw new \Exception("Can't find user on Youtube");
				}
				if(!$entity){
					$entity = new Uploader();
				}
				$entity->setCanonicalUsername($canonical_name);
        		$platform = $this->em->getRepository('AcceseoMoonmetricsBundle:Platform')->find(1);
				$entity->setPlatform($platform);
				$entity->setPlatformUploaderId($uploader_id);
				$this->em->persist($entity);
				$this->em->flush();
			} catch (\Exception $e) {
				return null;
			}
		}
		return $entity;
	}
	public function indexChannelByUploaderName($uploader, $force=false)
	{
		$canonical_name = $this->utils->strToCanonical($uploader);
		$uploader_entity = $this->em->getRepository('AcceseoMoonmetricsBundle:Uploader')->findOneBy(array('canonical_username' => $canonical_name));
		$entity = null;
		if(!$uploader_entity || $force){
			try {
				$uploader_entity = $this->indexUploader($canonical_name);
				if($uploader_entity == null){
					throw new \Exception("Can't find user on Youtube");
				}
			} catch (\Exception $e) {
				return null;
			}
		} 
		try {
			$channelId = $this->api->getChannelIdByUploaderName($uploader_entity->getCanonicalUsername());
			if($channelId == null){
				throw new \Exception("Can't find channel on Youtube");
			}
			$entity = $this->indexChannelById($channelId, null, $force);
		} catch (\Exception $e) {
			return null;
		}
		return $entity;
	}
	
	public function indexChannelByTitle($channel_title, $force=false)
	{
		$canonical_title = $this->utils->strToCanonical($channel_title);
		$entity = $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->findOneBy(array('canonical_title' => $canonical_title));
		
		if(!$entity || $force){
			try {
				$channelId = $this->api->getChannelIdByTitle($channel_title);
				if($channelId == null){
					throw new \Exception("Can't find channel on Youtube");
				}
				$entity = $this->indexChannelById($channelId, $channel_title, $force);
			} catch (\Exception $e) {
				return null;
			}
		}
		return $entity;
	}
	public function indexChannelById($channel_id, $channel_title=null, $force=false)
	{
		$entity = $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->findOneBy(array('platform_channel_id' => $channel_id));
		if(!$entity || $force){
			try {
				$snippetArray = $this->api->getChannelSnippetArray($channel_id);
				if($snippetArray == null){
					throw new \Exception("Can't find channel on Youtube");
				}
				$canonical_title = ($channel_title == null ? null : $this->utils->strToCanonical($channel_title));
				$canonical_title_api = $this->utils->strToCanonical($snippetArray['title']);
				if($channel_title != null && $canonical_title != $canonical_title_api){
					throw new \Exception("Can't find channel on Youtube");
				}
				$brandingSettings = $this->api->getChannelBrandingSettings($channel_id);
				if(!$entity){
					$entity = new Channel();
				}
				$entity->setTitle($snippetArray['title']);
				$entity->setCanonicalTitle($canonical_title_api);
				$entity->setDescription($snippetArray['description']);
				$entity->setThumbnail($snippetArray['thumbnail']);
        		$platform = $this->em->getRepository('AcceseoMoonmetricsBundle:Platform')->find(1);
				$entity->setPlatform($platform);
				$entity->setPlatformChannelId($channel_id);
				$entity->setPublishedAt(new \DateTime(date('Y-m-d H:i:s', strtotime($snippetArray['publishedAt']))));
				$entity->setLastScrapped(new \DateTime(date('Y-m-d H:i:s')));
				if($brandingSettings != null && $brandingSettings->getChannel() != null && $brandingSettings->getChannel() != null){
					$discoveryEvent = new ChannelDiscoveryEvent(); 
					$featuredChannels = $brandingSettings->getChannel()->getFeaturedChannelsUrls();
					if($featuredChannels){					
						$entity->emptyFeaturedChannels();
						foreach ($featuredChannels as $key => $featuredChannel) {
							$featuredChannelEntity = $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->findOneBy(array('platform_channel_id' => $featuredChannel));
							if($featuredChannelEntity){
								$entity->addFeaturedChannel($featuredChannelEntity);
							} else {
								$discoveryEvent->addChannel($featuredChannel);
							}
						}
						if(count($discoveryEvent->getChannels()) > 0){
							$this->ed->dispatch('acceseo.events.channel.discovery', $discoveryEvent);
						}
					}
				}
				$this->em->persist($entity);
				$this->em->flush();
				$this->getLatestChannelStatisticsArray($channel_id, true);
//				$this->rank->add(array($rankStats));
			} catch (\Exception $e) {
				return null;
			}
		}
		return $entity;
	}
	public function indexChannelsByIdBatch($channel_ids)
	{
		$channel_ids = array_unique($channel_ids);
		try {
			$data = $this->api->getChannelSnippetStatisticsBrandingSettingsBatchArray($channel_ids);
			if($data == null || count($channel_ids) != count($data)){
				throw new \Exception("Can't find channel on Youtube");
			}
			foreach ($data as $key => $d) {
				$entity = $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->findOneBy(array('platform_channel_id' => $key));
				if(!$entity){
					$entity = new Channel();
				}

				$canonical_title_api = $this->utils->strToCanonical($d['title']);

				$entity->setTitle($d['title']);
				$entity->setCanonicalTitle($canonical_title_api);
				$entity->setDescription($d['description']);
				$entity->setThumbnail($d['thumbnail']);
        		$platform = $this->em->getRepository('AcceseoMoonmetricsBundle:Platform')->find(1);
				$entity->setPlatform($platform);
				$entity->setPlatformChannelId($key);
				$entity->setPublishedAt(new \DateTime(date('Y-m-d H:i:s', strtotime($d['publishedAt']))));
				$entity->setLastScrapped(new \DateTime(date('Y-m-d H:i:s')));

				$statistics = new ChannelStatistics();
				$statistics->setChannel($entity);
				$statistics->setCommentCount($d['commentCount']);
				$statistics->setHiddenSubscriberCount($d['hiddenSubscriberCount']);
				$statistics->setSubscriberCount($d['subscriberCount']);
				$statistics->setVideoCount($d['videoCount']);
				$statistics->setViewCount($d['viewCount']);
				$entity->addChannelStatistic($statistics);
				
				if($d['brandingSettings'] != null && $d['brandingSettings']->getChannel() != null){
					$discoveryEvent = new ChannelDiscoveryEvent(); 
					$featuredChannels = $d['brandingSettings']->getChannel()->getFeaturedChannelsUrls();
					if($featuredChannels){
						$entity->emptyFeaturedChannels();
						foreach ($featuredChannels as $key => $featuredChannel) {
							$featuredChannelEntity = $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->findOneBy(array('platform_channel_id' => $featuredChannel));
							if($featuredChannelEntity){
								$entity->addFeaturedChannel($featuredChannelEntity);
							} else {
								$discoveryEvent->addChannel($featuredChannel);
							}
						}
						if(count($discoveryEvent->getChannels()) > 0){
							$this->ed->dispatch('acceseo.events.channel.discovery', $discoveryEvent);
						}
					}
				}
				$this->em->persist($statistics);
				$this->em->persist($entity);
				$rankStats = array(
					'channel_id' => $entity->getId(),
					'subscriber_count' => $statistics->getSubscriberCount(),
					'view_count' => $statistics->getViewCount()
				);
				$this->rank->add(array($rankStats));
			}
			$this->em->flush();
		} catch (\Exception $e) {
			return null;
		}
		return true;
	}
	public function discoverChannelsByIdBatch($channel_ids)
	{
		$channel_ids = array_unique($channel_ids);
		$new_channels = array();
		try {
			foreach ($channel_ids as $key => $c) {
				$channel = $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->findOneBy(array('platform_channel_id' => $c));
				if(!$channel){
					$new_channels[] = $c;
				}
			}
			return $this->indexChannelsByIdBatch($channel_ids);
		} catch (\Exception $e) {
			return null;
		}
	}
	public function getVideoEntity($video_id)
	{
		$entity = $this->em->getRepository('AcceseoMoonmetricsBundle:Video')->findOneBy(array('platform_video_id' => $video_id));
		if(!$entity){
			$entity = $this->indexVideo($video_id);
		}
		return $entity;
	}
	public function indexVideo($video_id, $force = false)
	{
		$entity = $this->em->getRepository('AcceseoMoonmetricsBundle:Video')->findOneBy(array('platform_video_id' => $video_id));
		if(!$entity || $force){
			try {
				$snippetArray = $this->api->getVideoSnippetArray($video_id);
				$contentDetailsArray = $this->api->getVideoContentDetailsArray($video_id);
				if($snippetArray == null || $contentDetailsArray == null){
					throw new \Exception("Can't find video on Youtube");
				}
				if(!$entity){
					$entity = new Video();
				}
				$entity->setTitle($snippetArray['title']);
				$entity->setDescription($snippetArray['description']);
				$entity->setThumbnail($snippetArray['thumbnail']);
				$entity->setPlatformVideoId($video_id);
				$platform = $this->em->getRepository('AcceseoMoonmetricsBundle:Platform')->find(1);
				$entity->setPlatform($platform);
				$channel = $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->findOneBy(array("platform_channel_id" => $snippetArray['channelId']));
				$channel = ($channel == null ? $this->indexChannelById($snippetArray['channelId']) : $channel);
				$entity->setChannel($channel);
				$entity->setPublishedAt(new \DateTime(date('Y-m-d H:i:s', strtotime($snippetArray['publishedAt']))));
				$entity->setLastScrapped(new \DateTime(date('Y-m-d H:i:s')));
				$entity->setDuration($contentDetailsArray['duration']);
				$entity->setDefinition($contentDetailsArray['definition']);
				$this->em->persist($entity);
				$this->em->flush();

				$this->getLatestVideoStatisticsArray($video_id, true);
			} catch (\Exception $e) {
				return null;
			}
		}
		return $entity;
	}
	public function indexVideosBatch($video_ids)
	{
		$video_ids = array_unique($video_ids);
		try {
			$data = $this->api->getVideoContentDetailsSnippetStatisticsBatchArray($video_ids);
			if($data == null || count($video_ids) != count($data)){
				throw new \Exception("Can't find video on Youtube");
			}
			foreach ($data as $key => $d) {
				$entity = $this->em->getRepository('AcceseoMoonmetricsBundle:Video')->findOneBy(array('platform_video_id' => $key));
				if(!$entity){
					$entity = new Video();
				}
				$entity->setTitle($d['title']);
				$entity->setDescription($d['description']);
				$entity->setThumbnail($d['thumbnail']);
				$entity->setPlatformVideoId($key);
				$platform = $this->em->getRepository('AcceseoMoonmetricsBundle:Platform')->find(1);
				$entity->setPlatform($platform);
				$channel = $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->findOneBy(array("platform_channel_id" => $d['channelId']));
				$channel = ($channel == null ? $this->indexChannelById($d['channelId']) : $channel);
				$entity->setChannel($channel);
				$entity->setPublishedAt(new \DateTime(date('Y-m-d H:i:s', strtotime($d['publishedAt']))));
				$entity->setDuration($d['duration']);
				$entity->setDefinition($d['definition']);
				$statistics = new VideoStatistics();
				$statistics->setVideo($entity);
				$statistics->setCommentCount($d['commentCount']);
				$statistics->setFavoriteCount($d['favoriteCount']);
				$statistics->setLikeCount($d['likeCount']);
				$statistics->setDislikeCount($d['dislikeCount']);
				$statistics->setViewCount($d['viewCount']);
				$entity->setLastScrapped(new \DateTime(date('Y-m-d H:i:s')));
				$entity->addVideoStatistic($statistics);
				$this->em->persist($statistics);
				$this->em->persist($entity);
			}
			$this->em->flush();
		} catch (\Exception $e) {
			return null;
		}
		return true;
	}
	public function getLatestVideoStatisticsBatchArray($video_ids)
	{
		$video_ids = array_unique($video_ids);
		try {
			$statisticsArray = $this->api->getVideoStatisticsBatchArray($video_ids);
			if($statisticsArray == null){
				throw new \Exception("Can't find video on Youtube");
			}
			foreach ($statisticsArray as $key => $stats) {
				$video = $this->getVideoEntity($key);
				$statistics = new VideoStatistics();
				$statistics->setVideo($video);
				$statistics->setCommentCount($stats['commentCount']);
				$statistics->setFavoriteCount($stats['favoriteCount']);
				$statistics->setLikeCount($stats['likeCount']);
				$statistics->setDislikeCount($stats['dislikeCount']);
				$statistics->setViewCount($stats['viewCount']);
				$video->setLastScrapped(new \DateTime(date('Y-m-d H:i:s')));
				$video->addVideoStatistic($statistics);
				$this->em->persist($statistics);
				$this->em->persist($video);
			}
			$this->em->flush();
		} catch (\Exception $e) {
			return null;
		}
		return true;
	}
	public function getAllPlaylistItemsBatch($playlist_id)
	{
		$video_ids = array();
		$videos = array();
		$step = 25;
		$next_page_token = null;
		$total_videos = PHP_INT_MAX;
		try {
			for($i = 0; $i < $total_videos && ($next_page_token != null || $i == 0); $i += $step ){
				$response = $this->api->getPlaylistIds($playlist_id, $next_page_token, $step);
				$next_page_token = $response->getNextPageToken();
				foreach ($response->getItems() as $video) {
					array_push($video_ids, $video->snippet->resourceId->videoId);
				}
				$total_videos = $response->getPageInfo()->getTotalResults();
			}
			$chunks = array_chunk($video_ids, $step);
			foreach ($chunks as $chunk) {
				$batch_ok = $this->indexVideosBatch($chunk);
				if(!$batch_ok){
					throw new \Exception("Can't get playlist items on Youtube");
				}
			}
			return true;
		} catch (Exception $e) {
			return null;
		}
	}
}
