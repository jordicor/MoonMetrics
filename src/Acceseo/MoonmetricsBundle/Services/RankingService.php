<?php

namespace Acceseo\MoonmetricsBundle\Services;

use Acceseo\MoonmetricsBundle\Entity\Channel;
use Acceseo\MoonmetricsBundle\Entity\ChannelStatistics;

class RankingService
{
	private $em;
	private $mq;

	function __construct($em, $mq)
	{
		$this->em = $em;
		$this->mq = $mq;
	}

	public function add($channels)
	{
		$this->mq->pushRankings($channels);
	}
	public function getSubscriberCountRank($channel)
	{
		return $this->mq->rank();
	}
	public function getSubscriberCountRankings($channel)
	{
		$channels = array();
		$revrank = $this->mq->getSubscriberCountRevRank($channel);
		if($revrank == null){
			return $channels;
		}
		$start = $revrank-7;
		if($start < 0){
			$start = 0;
		}
		$stop = $revrank+7;
		$channel_list = $this->mq->getSubscriberCountRevRange($start, $stop);

		$current = $start;
		foreach ($channel_list as $c) {
			$rankedChannel = $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->find($c);
			if($rankedChannel){
				$channels[$current] = $rankedChannel;
			}
			$current = $current + 1;
		}
		
		return $channels;		
	}


	public function getSubscriberRanking($type_count, $stop)
	{
		$channel_list = $this->mq->getCountRevRange($type_count, 0, $stop);
	
		$current = 0;
		foreach ($channel_list as $c) {
			$rankedChannel = $this->em->getRepository('AcceseoMoonmetricsBundle:Channel')->find($c);
			if($rankedChannel){
				$channels[$current] = $rankedChannel;
			}
			$current = $current + 1;
		}
	
		return $channels;
	}
	
	
}
