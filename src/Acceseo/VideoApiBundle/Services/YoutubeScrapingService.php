<?php

namespace Acceseo\VideoApiBundle\Services;

use Goutte\Client;

class YoutubeScrapingService
{
	private $client;

	function __construct()
	{
		$this->client = new Client();
	}
	public function getClient()
	{
		return $this->client;
	}
	public function getChannelCrawler($channel)
	{
		$crawler = $this->client->request('GET', $channel->getChannelUrl());
		return $crawler;
	}
	public function getHeaderLinks($channel)
	{
		$ret = array();
		$crawler = $this->getChannelCrawler($channel);
		$crawler->filter('#header-links')->filter('a')->each(function ($node) use(&$ret) {
		    $ret[] = $node->attr('href');
		});
		return $ret;
	}
	public function getHeaderLinksText($channel)
	{
		$ret = array();
		$crawler = $this->getChannelCrawler($channel);
		$crawler->filter('#header-links')->each(function ($node) use(&$ret) {
		    $ret[] = $node->text();
		});
		return implode(' ', $ret);
	}
	public function isSubscribeUrl($haystack)
	{
		$needle = '?sub_confirmation=1';
		$length = strlen($needle);
		if ($length == 0) {
			return true;
		}
		return (substr($haystack, -$length) === $needle);
	}
	public function getUrlsFromText($text)
	{
	        $regex = '/https?\:\/\/[^\"\:\s]+/i';
	        preg_match_all($regex, $text, $matches);
	        return ($matches[0]);
	}
}