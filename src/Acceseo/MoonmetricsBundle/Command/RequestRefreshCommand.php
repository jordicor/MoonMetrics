<?php

namespace Acceseo\MoonmetricsBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class RequestRefreshCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('Moonmetrics:request:channel:all:refresh')
            ->setDescription('Get fresh data from every indexed video')
        ;
    }

    /**
     * Queries all channels from the database and pushes each PlatformChannelId to the channels refresh jobs queue
     * @param  InputInterface  $input
     * @param  OutputInterface $output
     * @return
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $start = microtime(true);
        $mq = $this->getContainer()->get('acceseo.moonmetrics.mq');
        $priority = 5;

        $em = $this->getContainer()->get('doctrine')->getManager();
        $countQuery = $em->createQuery("SELECT max(c.id) FROM AcceseoMoonmetricsBundle:Channel c");
        $count = $countQuery->execute(array(), \Doctrine\ORM\Query::HYDRATE_SINGLE_SCALAR);

        $output->writeln("[Request:channels:all:refresh] #".$count." channels");
        
        $last_id = 0;
        $step = 500;
        for ($i=0; $i < $count; $i += $step) {
            $channel_ids = array();
            $query = $em->createQuery("SELECT c.platform_channel_id, c.id FROM AcceseoMoonmetricsBundle:Channel c WHERE c.id > :last_id")
                            ->setMaxResults($step);
            $channels = $query->execute(array(':last_id' => $last_id), \Doctrine\ORM\Query::HYDRATE_ARRAY);
            foreach ($channels as $key => $channel) {
                $channel_ids[] = $channel['platform_channel_id'];
            }
            if(count($channels)){
                $last_id = $channels[count($channels) - 1]['id'];
            }
            $mq->pushRefreshChannels($channel_ids, $priority);
        }

        $end = microtime(true);
        $output->writeln(($end-$start)." s");
    }
}
