<?php

namespace Acceseo\MoonmetricsBundle\EventListener;

use Doctrine\ORM\EntityManager;
use Symfony\Component\DependencyInjection\Container;
use Acceseo\VideoApiBundle\Event\ChannelDiscoveryEvent;

class ChannelDiscoveryListener
{

    private $mq;

    public function __construct($mq)
    {
        $this->mq = $mq;
    }

    public function onDiscoveryEvent(ChannelDiscoveryEvent $event)
    {
        $channels = $event->getChannels();
        $this->mq->pushDiscoverChannels($channels);
    }
}

