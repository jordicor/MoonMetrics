<?php
namespace Acceseo\MoonmetricsBundle\Services;

class BitlyProxyService
{
	private $baseurl;
	private $bitly;

	public function __construct($bitly) {
		$this->baseurl = 'http://bit.ly';
		$this->bitly = $bitly;
	}
	public function getExpandedUrl($shortened)
	{
		$expanded = $shortened;
		try {
			$length = strlen($this->baseurl);
			if(substr($shortened, 0, $length) === $this->baseurl){
				$bitly_expanded = $this->bitly->bitly_v3_expand($shortened);
    			if(count($bitly_expanded) > 0){
        			$bitly_expanded = $bitly_expanded[0];

           			if(strlen($bitly_expanded['long_url']) > 0 ){
            				$expanded = $bitly_expanded['long_url'];
        			}
    			}
			}
			return $expanded;
		} catch (Exception $e) {
			return $shortened;
		}
		
	}
}