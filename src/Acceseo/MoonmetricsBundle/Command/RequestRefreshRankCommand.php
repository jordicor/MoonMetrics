<?php

namespace Acceseo\MoonmetricsBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class RequestRefreshRankCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('Moonmetrics:request:refresh:rank')
            ->setDescription('Requests rankings refresh')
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

        $em = $this->getContainer()->get('doctrine')->getManager();
        $countQuery = $em->createQuery("SELECT max(c.id) FROM AcceseoMoonmetricsBundle:Channel c");
        $count = $countQuery->execute(array(), \Doctrine\ORM\Query::HYDRATE_SINGLE_SCALAR);

        $output->writeln("[Request:channels:all:refresh] #".$count." channels");
        
        $last_id = 0;
        $step = 500;
        for ($i=0; $i < $count; $i += $step) {
            $channel_ids = array();
                $query ='SELECT cs.channel_id, cs.subscriber_count, cs.view_count
                        FROM
                          ChannelStatistics cs
                          JOIN (
                              SELECT channel_id, MAX(`timestamp`) AS `timestamp` FROM ChannelStatistics WHERE channel_id > '.$last_id.'  and channel_id < '.($last_id + $step).' GROUP BY channel_id
                          ) maxts ON cs.channel_id = maxts.channel_id
                                AND cs.`timestamp` = maxts.`timestamp`
                        WHERE cs.channel_id > '.$last_id.' and cs.channel_id < '.($last_id + $step).'
                        ORDER BY `cs`.`channel_id` ASC';
            $stmt = $em->getConnection()->prepare($query);
            $stmt->execute();
            $channels = $stmt->fetchAll();

            if(count($channels)){
                $last_id = $channels[count($channels) - 1]['channel_id'];
            } else {
                $last_id = $last_id + $step;
            }
            $mq->pushRankings($channels);
        }

        $end = microtime(true);
        $output->writeln(($end-$start)." s");
    }
}
