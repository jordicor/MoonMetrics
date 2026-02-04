<?php
namespace Acceseo\VideoApiBundle\Event;
 
use Symfony\Component\EventDispatcher\Event;
 
class ChannelDiscoveryEvent extends Event
{
    private $channel_ids = array();
 
    public function addChannel($channel_id)
    {
        $this->channel_ids[] = $channel_id;
    }
 
    public function getChannels()
    {
        return $this->channel_ids;
    }
}