<?php
namespace Acceseo\MoonmetricsBundle\Services;

class MessageQueueService
{
	private $redis;
	private $chunk_size;

	public function __construct($redis, $chunk_size) {
		$this->redis = $redis;
		$this->chunk_size = $chunk_size;
	}
	public function pushIndexVideos($video_ids, $priority = 5)
	{
		$q = 'videos:index:'.$priority;
		$msg = array();
		foreach ($video_ids as $v) {
			$msg[] = $this->packMsg($v);
		}
		$this->redis->mrpush($q, $msg, true);
	}
	public function popIndexVideos($priority = null)
	{
		$least = ($priority != null ? $priority : 5);
		$most = ($priority != null ? $priority : 0);
		$msgs = array();
		foreach (range($most, $least) as $p) {
		    $q = 'videos:index:'.$p;
			if($this->redis->llen($q)){
			    $msgs = $this->redis->mlpop($q, $this->chunk_size, true);
			    if($msgs != null) return $msgs;
			}
		}
		return $msgs;
	}
	public function pushIndexChannels($channel_ids, $priority = 5)
	{
		$q = 'channels:index:'.$priority;
		$msg = array();
		foreach ($channel_ids as $c) {
			$msg[] = $this->packMsg($c);
		}

		$this->redis->mrpush($q, $msg, true);
	}
	public function popIndexChannels($priority = null)
	{
		$least = ($priority != null ? $priority : 5);
		$most = ($priority != null ? $priority : 0);
		$msgs = array();
		foreach (range($most, $least) as $p) {
		    $q = 'channels:index:'.$p;
			if($this->redis->llen($q)){
			    $msgs = $this->redis->mlpop($q, $this->chunk_size, true);
			    if($msgs != null) return $msgs;
			}
		}
		return $msgs;
	}
	public function pushDiscoverChannels($channel_ids, $priority = 5)
	{
		$q = 'channels:discover:'.$priority;
		$msg = array();
		foreach ($channel_ids as $c) {
			$msg[] = $this->packMsg($c);
		}

		$this->redis->mrpush($q, $msg, true);
	}
	public function popDiscoverChannels($priority = null)
	{
		$least = ($priority != null ? $priority : 5);
		$most = ($priority != null ? $priority : 0);
		$msgs = array();
		foreach (range($most, $least) as $p) {
		    $q = 'channels:discover:'.$p;
			if($this->redis->llen($q)){
			    $msgs = $this->redis->mlpop($q, $this->chunk_size, true);
			    if($msgs != null) return $msgs;
			}
		}
		return $msgs;
	}
	public function pushRefreshChannels($channel_ids, $priority = 5)
	{
		$msg = array();
		foreach ($channel_ids as $key => $c) {
			$msg[] = $this->packMsg($c);
		}
		$q = 'channels:refresh:'.$priority;
		$this->redis->mrpush($q, $msg, true);
	}
	public function popRefreshChannels($priority = null)
	{
		$least = ($priority != null ? $priority : 5);
		$most = ($priority != null ? $priority : 0);
		$msgs = array();
		foreach (range($most, $least) as $p) {
		    $q = 'channels:refresh:'.$p;
		    if($this->redis->llen($q)){
			    $msgs = $this->redis->mlpop($q, $this->chunk_size, true);
			    if($msgs != null) return $msgs;
			}
		}
		return $msgs;
	}

	public function pushIndexPlaylists($playlist_ids, $priority = 5)
	{
		$msg = array();
		foreach ($playlist_ids as $key => $p) {
			$msg[] = $this->packMsg($p);
		}
		$q = 'playlists:index:'.$priority;
		$this->redis->mrpush($q, $msg, true);
	}
	public function popIndexPlaylist($priority = null)
	{
		$least = ($priority != null ? $priority : 5);
		$most = ($priority != null ? $priority : 0);
		$msgs = array();
		foreach (range($most, $least) as $p) {
		    $q = 'playlists:index:'.$p;
		    if($this->redis->llen($q)){
			    $msgs = $this->redis->mlpop($q, 1, true);
			    if($msgs != null) return $msgs;
			}
		}
		return $msgs;
	}
	public function packMsg($id)
	{
		$tz = new \DateTimeZone('Europe/Madrid');
		$ts = new \DateTime("now",$tz);
		return array('id' => $id, 'ts' => $ts);
	}

	public function pushRankings($channels)
	{
		$msg = array();
		$q_sub = 'rank:channels:subscriber_count';
		$q_view = 'rank:channels:view_count';
		foreach ($channels as $c) {
			$this->redis->zadd($q_sub, $c['subscriber_count'], (string)$c['channel_id']);
			$this->redis->zadd($q_view, $c['view_count'], (string)$c['channel_id']);
		}
	}
	public function getSubscriberCountRevRank($channel)
	{
		$q_sub = 'rank:channels:subscriber_count';
		return $this->redis->zrevrank($q_sub, $channel->getId());
	}
	public function getSubscriberCountRevRange($start, $stop)
	{
		$q_sub = 'rank:channels:subscriber_count';
		return $this->redis->zrevrange($q_sub, $start, $stop);
	}
	
	public function getCountRevRange($type_count, $start, $stop)
	{
		$q_sub = 'rank:channels:'.$type_count; // type_count: subscriber_count | view_count
		return $this->redis->zrevrange($q_sub, $start, $stop);
	}
	
}