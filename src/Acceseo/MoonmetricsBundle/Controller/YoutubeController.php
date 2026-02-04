<?php

namespace Acceseo\MoonmetricsBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\Process\Process;
use Symfony\Component\HttpFoundation\Response;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Component\HttpFoundation\JsonResponse;

use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;

use Acceseo\MoonmetricsBundle\Entity\Channel;
use Acceseo\MoonmetricsBundle\Entity\Video;
use Acceseo\MoonmetricsBundle\Entity\Platform;
use Acceseo\MoonmetricsBundle\Command\RequestIndexallCommand;

use Symfony\Component\Stopwatch\Stopwatch;

// use Acceseo\VideoApiBundle\Services\GoogleApiService as GoogleApi;


class YoutubeController extends Controller
{
    /**
     * @Route("/youtube/stats/c/{q}", defaults={"status" = "cached"}, name = "youtube_c")
     * @Route("/youtube/stats/c/{q}/fresh", defaults={"status" = "fresh"}, name = "youtube_c_fresh")
     *  Template("AcceseoMoonmetricsBundle:Channel:index.html.twig")
     */
    public function channelAction($q, $status)
    {
    	
     if (strtolower($q) == 'luk3man5') { /* petición de un youtuber para que no aparezca su canal */
     	die();
     }	
     
if($this->container->get( 'kernel' )->getEnvironment() == 'dev'){
    $stopwatch = $this->container->get('debug.stopwatch');
} else {
    $stopwatch = new Stopwatch();
}
$stopwatch->start('setup');
        $fresh = $status == "fresh";
        $proxy = $this->get('acceseo.videoapi.youtube.proxy');
        $channel = $proxy->getChannelEntity($q);
        $api = $this->get('acceseo.videoapi.google.api');
        $rankings = $this->get('acceseo.moonmetrics.ranking');
$stopwatch->stop('setup');
$stopwatch->start('info');
        $info = $this->getChannelInfo($proxy, $channel, $fresh);
$stopwatch->stop('info');

$stopwatch->start('rankings');
        $info['rankings']['subscriberCount'] = $rankings->getSubscriberCountRankings($channel);
$stopwatch->stop('rankings');
        
        $response = new Response();

        // mark the response as either public or private
        $response->setPublic();

        // set the private or shared max age
        $response->setMaxAge(600);
        $response->setSharedMaxAge(600);

        return $this->render('AcceseoMoonmetricsBundle:Channel:index.html.twig',$info,$response);

//	return $info;
    }


    /**
     * @Route("/youtube/stats/c/{q}/monthly", defaults={"status" = "cached"}, name = "youtube_m")
     *  Template("AcceseoMoonmetricsBundle:Channel:monthly.html.twig")
     */
    public function monthlyAction($q, $status)
    {
    	if($this->container->get( 'kernel' )->getEnvironment() == 'dev'){
    		$stopwatch = $this->container->get('debug.stopwatch');
    	} else {
    		$stopwatch = new Stopwatch();
    	}
    	$stopwatch->start('setup');
    	$fresh = $status == "fresh";
    	$proxy = $this->get('acceseo.videoapi.youtube.proxy');
    	$channel = $proxy->getChannelEntity($q);
    	$api = $this->get('acceseo.videoapi.google.api');
    	$rankings = $this->get('acceseo.moonmetrics.ranking');
    	$stopwatch->stop('setup');
    	$stopwatch->start('info');
    	$info = $this->getChannelInfo($proxy, $channel, $fresh);
    	$stopwatch->stop('info');
    
    	$response = new Response();
    
    	// mark the response as either public or private
    	$response->setPublic();
    
    	// set the private or shared max age
    	$response->setMaxAge(600);
    	$response->setSharedMaxAge(600);
    
    	return $this->render('AcceseoMoonmetricsBundle:Channel:monthly.html.twig',$info,$response);
    
    	//	return $info;
    }
    

    /**
     * @Route("/youtube/stats/c/{q}/backlinks", defaults={"status" = "cached"}, name = "youtube_b")
     */
    public function backlinksAction($q, $status)
    {
     
if($this->container->get( 'kernel' )->getEnvironment() == 'dev'){
    $stopwatch = $this->container->get('debug.stopwatch');
} else {
    $stopwatch = new Stopwatch();
}
$stopwatch->start('setup');
        $fresh = $status == "fresh";
        $proxy = $this->get('acceseo.videoapi.youtube.proxy');
        $channel = $proxy->getChannelEntity($q);
        $api = $this->get('acceseo.videoapi.google.api');
        $rankings = $this->get('acceseo.moonmetrics.ranking');
$stopwatch->stop('setup');
$stopwatch->start('info');
        $info = $this->getChannelInfo($proxy, $channel, $fresh);
$stopwatch->stop('info');

$stopwatch->start('rankings');
        $info['rankings']['subscriberCount'] = $rankings->getSubscriberCountRankings($channel);
$stopwatch->stop('rankings');
        
        $response = new Response();

        // mark the response as either public or private
        $response->setPublic();

        // set the private or shared max age
        $response->setMaxAge(600);
        $response->setSharedMaxAge(600);

        return $this->render('AcceseoMoonmetricsBundle:Channel:backlinks.html.twig',$info,$response);

//	return $info;
        }
    
    
    
     /**
     * @Route("/youtube/stats/c/{q}/mostviewed", name = "youtube_c_mostviewed")
     */
    public function channelMostViewedVideoAction($q)
    {
        $em = $this->getDoctrine()->getManager();
        $query = $em->createQuery('SELECT v
            FROM Acceseo\MoonmetricsBundle\Entity\Video v,
            Acceseo\MoonmetricsBundle\Entity\VideoStatistics vs,
            Acceseo\MoonmetricsBundle\Entity\Channel c
            WHERE v.channel = c and vs.video = v and c.platform_channel_id = :q ORDER BY vs.view_count DESC')
        ->setParameter('q', $q)
        ->setMaxResults(1);
        $video = $query->getOneOrNullResult();   
        if($video){
            return new JsonResponse(array('error' => false, 'channel' => $q, 'video' => $video->getPlatformVideoId(), 'title' => $video->getTitle(), 'url' => $video->getVideoUrl()));

        } else {
            return new JsonResponse(array('error' => true, 'channel' => $q));
        }
    }
    /**
     * @Route("/youtube/stats/c/{q}/mostliked", name = "youtube_c_mostliked")
     */
    public function channelMostLikedVideoAction($q)
    {
        $em = $this->getDoctrine()->getManager();
        $query = $em->createQuery('SELECT v
            FROM Acceseo\MoonmetricsBundle\Entity\Video v,
            Acceseo\MoonmetricsBundle\Entity\VideoStatistics vs,
            Acceseo\MoonmetricsBundle\Entity\Channel c
            WHERE v.channel = c and vs.video = v and c.platform_channel_id = :q ORDER BY vs.like_count DESC')
        ->setParameter('q', $q)
        ->setMaxResults(1);
        $video = $query->getOneOrNullResult();   
        if($video){
            return new JsonResponse(array('error' => false, 'channel' => $q, 'video' => $video->getPlatformVideoId(), 'title' => $video->getTitle(), 'url' => $video->getVideoUrl()));

        } else {
            return new JsonResponse(array('error' => true, 'channel' => $q));
        }
    }
    /**
     * @Route("/youtube/stats/c/{q}/lastvideo", name = "youtube_c_lastvideo")
     */
    public function channelLastVideoAction($q)
    {
        $em = $this->getDoctrine()->getManager();
        $query = $em->createQuery('SELECT v
            FROM Acceseo\MoonmetricsBundle\Entity\Video v,
            Acceseo\MoonmetricsBundle\Entity\Channel c
            WHERE v.channel = c and c.platform_channel_id = :q ORDER BY v.id ASC')
        ->setParameter('q', $q)
        ->setMaxResults(1);
        $video = $query->getOneOrNullResult();   
        if($video){
            return new JsonResponse(array('error' => false, 'channel' => $q, 'video' => $video->getPlatformVideoId(), 'title' => $video->getTitle(), 'url' => $video->getVideoUrl()));

        } else {
            return new JsonResponse(array('error' => true, 'channel' => $q));
        }
    }

    /**
     * @Route("/youtube/stats/c/{channel_id}/checklist", name = "youtube_c_checklist")
     * @Template("AcceseoMoonmetricsBundle:Channel:checklist.html.twig")
     */
    public function channelChecklistAction($channel_id)
    {
            $proxy = $this->get('acceseo.videoapi.youtube.proxy');
            $api = $this->get('acceseo.videoapi.google.api');
            $scraper = $this->get('acceseo.videoapi.youtube.scraper');
            $channel = $proxy->getChannelEntityById($channel_id);
            return $this->getChannelChecklistInfo($proxy, $api, $scraper, $channel);
    }

    /**
     * @Route("/youtube/stats/v/{video_id}", defaults={"status" = "cached"}, name = "youtube_v")
     * @Route("/youtube/stats/v/{video_id}/fresh", defaults={"status" = "fresh"}, name = "youtube_v_fresh")
     * @Template("AcceseoMoonmetricsBundle:Video:index.html.twig")
     */
    public function videoAction($video_id, $status)
    {
            $fresh = $status == "fresh";
            $proxy = $this->get('acceseo.videoapi.youtube.proxy');
            $video = $proxy->getVideoEntity($video_id);
            return$this->getVideoInfo($proxy, $video, $fresh);
    }

    /**
     * @Route("/youtube/stats/c/{q}/indexall", name="youtube_c_indexall")
     * @Template("AcceseoMoonmetricsBundle:Channel:indexall.html.twig")
     */
    public function indexAllChannelAction($q)
    {
        $command = new RequestIndexallCommand();
        $command->setContainer($this->container);

        $input = new ArrayInput(array('channel' => $q,));
        $output = new NullOutput();

        $returnCode = $command->run($input, $output);
        if($returnCode != 0){
            die("Something went wrong");
        }
        return array();
    }
    private function getChannelChecklistInfo($proxy, $api, $scraper, $channel){
if($this->container->get( 'kernel' )->getEnvironment() == 'dev'){
    $stopwatch = $this->container->get('debug.stopwatch');
} else {
    $stopwatch = new Stopwatch();
}
        if($channel == null) die("Channel not found !!");
        $utils = $this->get('acceseo.moonmetrics.utils');
        $bitly = $this->get('acceseo.moonmetrics.bitly.proxy');
$stopwatch->start('getLatestChannelStatisticsArray', 'checklist');
        $last_statistics = $proxy->getLatestChannelStatisticsArray($channel->getPlatformChannelId(), false);
$stopwatch->stop('getLatestChannelStatisticsArray', 'checklist');
$stopwatch->start('getLatestChannelStatisticsArray', 'checklist');
        $timestamp = new \DateTime("-1 month");
        $em = $this->getDoctrine()->getManager();
        $last_month_statistics = $em->getRepository('AcceseoMoonmetricsBundle:ChannelStatistics')->createQueryBuilder('cs')
            ->where('cs.channel = :channel')
            ->andWhere('cs.timestamp >= :timestamp')
            ->setParameter('channel', $channel)
            ->setParameter('timestamp', $timestamp->format('Y-m-d'))
            ->orderBy('cs.timestamp', 'ASC')
            ->getQuery()->getResult();
        $last_month_statistics = (count($last_month_statistics) ? $last_month_statistics[0] : $last_statistics);
        $last_month_views = $last_statistics['viewCount'] - (is_array($last_month_statistics) ? $last_month_statistics['viewCount'] : $last_month_statistics->getViewCount());
$stopwatch->stop('getLatestChannelStatisticsArray', 'checklist');
        $totalseconds = 0;
        $totaltitleslength = 0;
        $totaldescriptionslength = 0; 
        $videos = count($channel->getVideos());
        $videos = ($videos  > 0 ? $videos : 1); //para evitar /0
        $averagegap = 'N/A';
        $total_likes = 0;
        $total_dislikes = 0;
        $total_views = 0;
        $total_comments = 0;
        $average_likes = 0;
        $average_dislikes = 0;
        $average_views = 0;
        $average_comments = 0;
        $average_ratio = 0;
        $first = null;
        $last = null;
$stopwatch->start('setup30', 'checklist');
        $videos_30 = array();
        if(is_array($channel->getVideos())){
            $videos_30 = (count($channel->getVideos()) > 30 ? array_slice($channel->getVideos(), -30,30, true) : $channel->getVideos());
        } else {
            $videos_30 = ($channel->getVideos() && $channel->getVideos()->count() > 30 ? $channel->getVideos()->slice(-30,30) : $channel->getVideos());
        }

        $videos_5 = array();
        if(is_array($channel->getVideos())){
            $videos_5 = (count($channel->getVideos()) > 5 ? array_slice($channel->getVideos(), -5,5, true) : $channel->getVideos());
        } else {
            $videos_5 = ($channel->getVideos() && $channel->getVideos()->count() > 5 ? $channel->getVideos()->slice(-5,5) : $channel->getVideos());
        }
$stopwatch->stop('setup30', 'checklist');
$stopwatch->start('videosloop', 'checklist');
        foreach ($videos_30 as $key => $value) {
            if(!$first || $first > $value->getPublishedAt()){
                $first = $value->getPublishedAt();
            }
            if(!$first || $last < $value->getPublishedAt()){
                $last = $value->getPublishedAt();
            }
            $interval = new  \DateInterval($value->getDuration());
            $totalseconds += $interval->y * 31556926 + $interval->m  * 2629743 + $interval->d*86400 + $interval->h*3600 + $interval->i*60 + $interval->s;
            $totaltitleslength += strlen($value->getTitle());
            $totaldescriptionslength += strlen($value->getDescription());
            $video_stats = $value->getLatestVideoStatistics();
            if($video_stats){
                $video_stats = $video_stats->getStatisticsArray();
                $total_likes += $video_stats['likeCount'];
                $total_dislikes += $video_stats['dislikeCount'];
                $total_views += $video_stats['viewCount'];
                $total_comments += $video_stats['commentCount'];
            }
        }

        if($videos > 1){
            $interval = $last->diff($first);
            $interval = $interval->y * 31556926 + $interval->m  * 2629743 + $interval->days*86400 + $interval->h*3600 + $interval->i*60 + $interval->s;
            $interval /=$videos;
            $averagegap = floor($interval);
            $average_likes = $total_likes/$videos;
            $average_dislikes = $total_dislikes/$videos;
            $average_views = $total_views/$videos;
            $average_comments = $total_comments/$videos;
            if($average_dislikes > 0){
                $average_ratio = $average_likes/$average_dislikes;
            } else {
                $average_ratio = 'N/A';
            }
        }
        $average_duration = floor($totalseconds/$videos);
$stopwatch->stop('videosloop', 'checklist');
$stopwatch->start('channelsloop', 'checklist');
        if(is_array($channel->getChannelStatistics())){
            $statistics_30 = (count($channel->getChannelStatistics()) > 30 ? array_slice($channel->getChannelStatistics(), -30,30, true) : $channel->getChannelStatistics());
        } else {
            $statistics_30 = ($channel->getChannelStatistics() && $channel->getChannelStatistics()->count() > 30 ? $channel->getChannelStatistics()->slice(-30,30) : $channel->getChannelStatistics());
        }

        $stats_views=array();
        $stats_subscribers=array();
        $stats_comments=array();
        $stats_views_string="";
        $stats_subscribers_string="";
        $stats_comments_string="";
        $i=0;

        foreach ($statistics_30 as $key => $value) {
            $stats_views_string = $stats_views_string . "[".$i.",".$value->getViewCount()."],";
            $stats_subscribers_string = $stats_subscribers_string . "[".$i.",".$value->getSubscriberCount()."],";
            $stats_comments_string = $stats_comments_string . "[".$i.",".$value->getCommentCount()."],";
            $i = $i +1;
        }
$stopwatch->stop('channelsloop', 'checklist');
$stopwatch->start('itemsinplaylist', 'checklist');
        $lang = $utils->languageDetection($channel->getDescription());
        $branding = $api->getChannelBrandingSettingsArray($channel->getPlatformChannelId());
        $playlists =$api->getChannelPlaylists($channel->getPlatformChannelId());
        $pageInfo = ($playlists ? $playlists->getPageInfo() : null);
	$playlistsCount  = ($pageInfo ? $pageInfo->getTotalResults() : 0);
        
        $sum_items_in_playlist = 0;
        $playlist_descriptions = true;
        foreach (($playlists ? $playlists->getItems() : array()) as $key => $item) {
            $sum_items_in_playlist += $item->getContentDetails()->getItemCount();
            if(strlen($item->getSnippet()->getDescription()) < 10){
                $playlist_descriptions= false;
            }
        }
        $average_items_in_playlist = $sum_items_in_playlist / ($playlistsCount > 0 ? $playlistsCount : 1);
$stopwatch->stop('itemsinplaylist', 'checklist');
$stopwatch->start('durationJuice', 'checklist');
        $duration_juice_bad_ocurrences = 0;
        foreach ($videos_30 as $key => $value) {
            $interval = new  \DateInterval($value->getDuration());
            $totalseconds += $interval->y * 31556926 + $interval->m  * 2629743 + $interval->d*86400 + $interval->h*3600 + $interval->i*60 + $interval->s;
            if($totalseconds > $average_duration * 1.25 || $totalseconds < $average_duration * 0.75){
                $duration_juice_bad_ocurrences = $duration_juice_bad_ocurrences + 1;
            }
        }
$stopwatch->stop('durationJuice', 'checklist');
$stopwatch->start('kwd-readability', 'checklist');
        $merged_texts = "";
        $kwd_description = null;
        $kwd_video = null;
        $kwd_playlist = null;
        $kwd_merged_texts = null;
        $readability_description = PHP_INT_MAX;
        $readability_video = PHP_INT_MAX;
        $readability_playlist = PHP_INT_MAX;
        $readability_merged_texts = PHP_INT_MAX;

        if($channel->getDescription() != null && strlen($channel->getDescription()) > 10){
            $kwd_description =  $utils->keywordDenstiy($channel->getDescription());
            $readability_description = $utils->readabilityIndex($channel->getDescription());
            $merged_texts .= $channel->getDescription();
        }
        $backlinksFeatured = $channel->getBacklinks();

        if((is_array($videos_30) && count($videos_30))){
            $keys = array_keys($videos_30);
            $k = $keys[count($videos_30)-1];
            $last_video = $videos_30[$k];
            $kwd_video = $utils->keywordDenstiy($last_video->getDescription());
            $readability_video = $utils->readabilityIndex($last_video->getDescription());
            $merged_texts .= $last_video->getDescription();
        } else if($videos_30 && $videos_30->count()){
            $last_video = $videos_30->last();
            $kwd_video = $utils->keywordDenstiy($last_video->getDescription());
            $readability_video = $utils->readabilityIndex($last_video->getDescription());
            $merged_texts .= $last_video->getDescription();
        }
        $playlists_5 = ($playlists ? $playlists->getItems() : array());
        if(count($playlists_5)){
            $keys = array_keys($playlists_5);
            $k = $keys[count($playlists_5)-1];
            $last_playlist = $playlists_5[$k];
            $kwd_playlist = $utils->keywordDenstiy($last_playlist->getSnippet()->getDescription());
            $readability_playlist = $utils->readabilityIndex($last_playlist->getSnippet()->getDescription());
            $merged_texts .= $last_playlist->getSnippet()->getDescription();
        }
        $kwd_merged_texts = $utils->keywordDenstiy($merged_texts);
        $readability_merged_texts = $utils->readabilityIndex($merged_texts);
$stopwatch->stop('kwd-readability', 'checklist');
$stopwatch->start('scraping-links', 'checklist');
        $header_links = $scraper->getHeaderLinks($channel);
        // $header_links[3] = 'https://www.youtube.com/user/crowdat?sub_confirmation=1';
        foreach ($header_links as $key => $value) {
            $header_links[$key] = $api->getExpandedUrl($value);
            $header_links[$key] = $bitly->getExpandedUrl($value);
        }
        $social_networks = array('facebook.com', 'twitter.com', 'plus.google.com', 'youtube.com', 'instagram.com');
        $header_custom_links = false;
        $header_social_links = false;
        $header_subscribe_links = false;
        foreach ($header_links as $key => $value) {
            $is_social = false;
            $header_subscribe_links = ($header_subscribe_links || $scraper->isSubscribeUrl($value));
            foreach ($social_networks as $snkey => $snvalue) {
                if(strpos($value, $snvalue) > -1){
                    $is_social = true;
                    break;
                }
            }
            $header_social_links = ($header_social_links || $is_social);
            $header_custom_links = ($header_custom_links || !$is_social);
            if($header_custom_links === true && $header_social_links === true){
                break;
            }
        }
        
        $videos_5_count = count($videos_5);
        $description_videos_5 = "";

        foreach ($videos_5 as $vid) {
            $description_videos_5 = $description_videos_5 . " " .$vid->getDescription();
        }
        $description_videos_5_links = $scraper->getUrlsFromText($description_videos_5);
        $description_videos_5_links = array_unique($description_videos_5_links, SORT_STRING);

        // $description_videos_5_links[3] = 'https://www.youtube.com/user/crowdat?sub_confirmation=1';
        foreach ($description_videos_5_links as $key => $value) {
            $description_videos_5_links[$key] = $api->getExpandedUrl($value);
            $description_videos_5_links[$key] = $bitly->getExpandedUrl($value);
        }

        $description_videos_custom_links = false;
        $description_videos_social_links = false;
        $description_videos_subscribe_links = false;
        foreach ($description_videos_5_links as $key => $value) {
            $is_social = false;
            $description_videos_subscribe_links = ($description_videos_subscribe_links || $scraper->isSubscribeUrl($value));
            foreach ($social_networks as $snkey => $snvalue) {
                if(strpos($value, $snvalue) > -1){
                    $is_social = true;
                    break;
                }
            }
            $description_videos_social_links = ($description_videos_social_links || $is_social);
            $description_videos_custom_links = ($description_videos_custom_links || !$is_social);
            if($description_videos_custom_links === true && $description_videos_social_links === true){
                break;
            }
        }
$stopwatch->stop('scraping-links', 'checklist');
        $contact_email_haystack = $description_videos_5 . ' ' . $channel->getDescription() . ' ' . $scraper->getHeaderLinksText($channel);
        // die($contact_email_haystack);
        preg_match_all('#([^@]+@[-a-z0-9.]+)#', $contact_email_haystack, $email_matches);
        $contact_email = (count($email_matches[1]) > 0);


        // die(print_r($header_links));
        return array(
            'channel' => $channel,
            'averages' => array(
                    'title' => sprintf('%0.2f',$totaltitleslength/$videos),
                    'description' => sprintf('%0.2f',$totaldescriptionslength/$videos),
                    'seconds' => sprintf('%0.2f',$totalseconds/$videos),
                    'time_between_uploads' => $averagegap,
                    'likes' => sprintf('%0.2f',$average_likes),
                    'dislikes' => sprintf('%0.2f',$average_dislikes),
                    'ratio_likes_dislikes' => sprintf('%0.2f',$average_ratio),
                    'views' => sprintf('%0.2f',$average_views),
                    'comments' => sprintf('%0.2f',$average_comments),
                    'duration' =>$average_duration,
                ),
            'stats_views' => $stats_views_string,
            'stats_subscribers' => $stats_subscribers_string,
            'stats_comments' => $stats_comments_string,
            'global_info' => array(
                'last_month_views' => $last_month_views,
                'total_subscribers' => $last_statistics['subscriberCount'],
                'last_month_estimation' => array('min' => $last_month_views/1000*0.5, 'max' => $last_month_views/1000*5),
                'detected_language' => $lang,
            ),
            'branding' => array(
                'thumbnail' => ($channel->getThumbnail() != null && strlen($channel->getThumbnail() &&  strpos($channel->getThumbnail(), '-c-k-no/photo.jpg') === false)),
                'bannerImage' => ($branding['bannerImage'] != null && strlen($branding['bannerImage']) && strpos($branding['bannerImage'], 'default_banner-') === false),
                'unsubscribedTrailer' => ($branding['unsubscribedTrailer'] != null && strlen($branding['unsubscribedTrailer'])),
                'description' => ($branding['description'] != null && strlen($branding['description'])),
                'keywords' => ($branding['keywords'] != null && strlen($branding['keywords'])),
                'showRelatedChannels' => $branding['showRelatedChannels'],
                'showBrowseView' => $branding['showBrowseView'],
                'featuredChannelsUrls' => ($branding['featuredChannelsUrls'] != null && count($branding['featuredChannelsUrls'])),
                'headerLinks' => array(
                    'social' => $header_social_links,
                    'custom' => $header_custom_links,
                    'subscribe' => $header_subscribe_links,
                ),
                'videoDescriptionsLinks' => array(
                    'social' => $description_videos_social_links,
                    'custom' => $description_videos_custom_links,
                    'subscribe' => $description_videos_subscribe_links,
                ),
                'contactEmail' => $contact_email,
            ),
            'content' => array(
                'playlists' => ($playlistsCount > 0),
                'playlistDescriptions' => ($playlist_descriptions),
                'playlistItems' => sprintf('%0.2f',$average_items_in_playlist),
                'durationJuice' => ($duration_juice_bad_ocurrences / $videos > 0.05),
            ),
            'seo' => array(
                'keywordDensity' => array(
                    'about' => $kwd_description,
                    'video' => $kwd_video,
                    'playlist' => $kwd_playlist,
                    'merged' => $kwd_merged_texts,
                ),
                'readabilityIndex' => array(
                    'about' => ($readability_description < 14),
                    'video' => ($readability_video < 14),
                    'playlist' => ($readability_playlist < 14),
                    'merged' => ($readability_playlist < 14),
                ),
                'backlinks' => array(
                    'featured' => $backlinksFeatured,
                ),
            ),
            'month_stats' =>$statistics_30,
        );
    }
    private function getChannelInfo($proxy, $channel, $fresh){
        if($channel == null) { header("HTTP/1.0 404 Not Found"); die("Channel not found !"); }
        $utils = $this->get('acceseo.moonmetrics.utils');
        $proxy->getChannelSnippetArray($channel->getPlatformChannelId(), $fresh);
        $last_statistics = $proxy->getLatestChannelStatisticsArray($channel->getPlatformChannelId(), $fresh);
		$totalseconds = 0;
        $totaltitleslength = 0;
        $totaldescriptionslength = 0; 
        $merged_texts = "";
        $channel_videos = ($channel->getVideos() ? $channel->getVideos() : array());
        $videos = count($channel_videos);
        $videos = ($videos > 0 ? $videos : 1); //para evitar /0
        $averagegap = 'N/A';
        $first = null;
        $last = null;
        $videos_30 = array();

        foreach ($channel_videos as $key => $value) {
            if(!$first || $first > $value->getPublishedAt()){
                $first = $value->getPublishedAt();
            }
            if(!$first || $last < $value->getPublishedAt()){
                $last = $value->getPublishedAt();
            }
            $interval = new  \DateInterval($value->getDuration());
            $totalseconds += $interval->y * 31556926 + $interval->m  * 2629743 + $interval->d*86400 + $interval->h*3600 + $interval->i*60 + $interval->s;
            $totaltitleslength += strlen($value->getTitle());
            $totaldescriptionslength += strlen($value->getDescription());
        }

        if($videos > 1){
            $interval = $last->diff($first);
            $interval = $interval->y * 31556926 + $interval->m  * 2629743 + $interval->d*86400 + $interval->h*3600 + $interval->i*60 + $interval->s;
            $interval /=$videos;
            $averagegap = floor($interval);
        }

        if($channel->getDescription() != null && strlen($channel->getDescription()) > 10){
            $merged_texts .= $channel->getDescription();
        }
        if (is_array($channel_videos) && count($channel_videos)) {
            $last_video = $channel_videos[count($channel_videos)-1];
        } else if($channel_videos && $channel_videos->count()) {
            $last_video = $channel_videos->last();
        }
        if((is_array($videos_30) && count($videos_30))){ $merged_texts .= $last_video->getDescription(); }
        $kwd_merged_texts = $utils->keywordDenstiy($merged_texts);

        if(is_array($channel->getChannelStatistics())){
            $statistics_30 = (count($channel->getChannelStatistics()) > 30 ? array_slice($channel->getChannelStatistics(), -30,30, true) : $channel->getChannelStatistics());
        } else {
            $statistics_30 = ($channel->getChannelStatistics() && $channel->getChannelStatistics()->count() > 30 ? $channel->getChannelStatistics()->slice(-30,30) : $channel->getChannelStatistics());
        }
        // $statistics = (count($channel->getChannelStatistics()) > 100 ? array_slice($channel->getChannelStatistics(), -100,100, true) : $channel->getChannelStatistics());
        $stats_views=array();
        $stats_subscribers=array();
        $stats_comments=array();
        $stats_views_string="0";
        $stats_subscribers_string="0";
        $stats_comments_string="0";
        $i=0;
        foreach ($statistics_30 as $key => $value) {
            // $s = "new Date('".$value->getTimestamp()->format('Y-m-d')."')";
            // $stats_views_string = $stats_views_string . "[".$s.",".$value->getViewCount()."],";
            $stats_views_string = $stats_views_string . "[".$i.",".$value->getViewCount()."],";
            // $stats_subscribers_string = $stats_subscribers_string . "[".$s.",".$value->getSubscriberCount()."],";
            $stats_subscribers_string = $stats_subscribers_string . "[".$i.",".$value->getSubscriberCount()."],";
            // $stats_comments_string = $stats_comments_string . "[".$s.",".$value->getCommentCount()."],";
            $stats_comments_string = $stats_comments_string . "[".$i.",".$value->getCommentCount()."],";
            $i = $i +1;
        }

        $timestamp = new \DateTime("-1 month");
        $em = $this->getDoctrine()->getManager();
        $last_month_statistics = $em->getRepository('AcceseoMoonmetricsBundle:ChannelStatistics')->createQueryBuilder('cs')
            ->where('cs.channel = :channel')
            ->andWhere('cs.timestamp >= :timestamp')
            ->setParameter('channel', $channel)
            ->setParameter('timestamp', $timestamp->format('Y-m-d'))
            ->orderBy('cs.timestamp', 'ASC')
            ->getQuery()->getResult();
        $last_month_statistics = (count($last_month_statistics) ? $last_month_statistics[0] : $last_statistics);
//        $last_month_views = $last_statistics['viewCount'] - (is_array($last_month_statistics) ? $last_month_statistics['viewCount'] : $last_month_statistics->getViewCount());
        
        if (is_object($last_month_statistics)) {
        	$last_month_views = $last_statistics['viewCount'] - (is_array($last_month_statistics) ? $last_month_statistics['viewCount'] : $last_month_statistics->getViewCount());	 
        } else {
        	$last_month_views = $last_statistics['viewCount'];
        }

        $lang = $utils->languageDetection($channel->getDescription());
        
        $backlinksFeatured = $channel->getBacklinks();

        return array(
            'channel' => $channel,
            'averages' => array(
                    'title' => sprintf('%0.2f',$totaltitleslength/$videos),
                    'description' => sprintf('%0.2f',$totaldescriptionslength/$videos),
                    'seconds' => sprintf('%0.2f',$totalseconds/$videos),
                    'gap' => $averagegap
                ),
            'total_uploaded' =>$totalseconds,
            'stats_views' => $stats_views_string,
            'stats_subscribers' => $stats_subscribers_string,
            'stats_comments' => $stats_comments_string,
            'month_stats' => $statistics_30,
            'keyword_density' => $kwd_merged_texts,
            'global_info' => array(
                'last_month_views' => $last_month_views,
                'total_subscribers' => $last_statistics['subscriberCount'],
                'last_month_estimation' => array('min' => $last_month_views/1000*0.5, 'max' => $last_month_views/1000*5),
                'detected_language' => $lang,
                ),
            'seo' => array(
                'backlinks' => array(
                    'featured' => $backlinksFeatured,
                    ),
                ),
            );
    }
    private function getVideoInfo($proxy, $video, $fresh)
    {
        if($video == null) die("Video not found");
        $proxy->getVideoSnippetArray($video->getPlatformVideoId(), $fresh);
        $proxy->getLatestVideoStatisticsArray($video->getPlatformVideoId(), $fresh);

        $interval = new  \DateInterval($video->getDuration());
        $seconds = $interval->y * 31556926 + $interval->m  * 2629743 + $interval->d*86400 + $interval->h*3600 + $interval->i*60 + $interval->s;
         
        if(is_array($video->getVideoStatistics())){
            $statistics_30 = (count($video->getVideoStatistics()) > 30 ? array_slice($video->getVideoStatistics(), -30,30, true) : $video->getVideoStatistics());
        } else {
            $statistics_30 = ($video->getVideoStatistics() && $video->getVideoStatistics()->count() > 30 ? $video->getVideoStatistics()->slice(-30,30) : $video->getVideoStatistics());
        }
        // $statistics = (count($video->getVideoStatistics()) > 100 ? array_slice($video->getVideoStatistics(), -100,100, true) : $video->getVideoStatistics());
        // $statistics_30 = (count($video->getVideoStatistics()) > 30 ? array_slice($video->getVideoStatistics(), -30,30, true) : $video->getVideoStatistics());

        $stats_views_string="";
        $stats_likes_string="";
        $stats_comments_string="";
        $i=0;
        foreach ($statistics_30 as $key => $value) {
            $stats_views_string = $stats_views_string . "[".$i.",".$value->getViewCount()."],";
            $stats_likes_string = $stats_likes_string . "[".$i.",".$value->getLikeCount()."],";
            $stats_comments_string = $stats_comments_string . "[".$i.",".$value->getCommentCount()."],";
            $i = $i +1;
        }

        return array(
            'video' => $video,
            'averages' => array(
                    'title' =>strlen($video->getTitle()),
                    'description' => strlen($video->getDescription()),
                    'seconds' => $seconds,
                ),
            'month_stats' =>$statistics_30,
            'stats_views' => $stats_views_string,
            'stats_likes' => $stats_likes_string,
            'stats_comments' => $stats_comments_string,
        );
    }
}
