<?php

namespace Acceseo\MoonmetricsBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class PerformDiscoverChannelCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('Moonmetrics:perform:channel:discover')
            ->setDescription('Performs discover operation on first queued channl')
        ;
    }

    /**
     * Pops one job from channels:discover queue, indexes the batch of channels.
     * @param  InputInterface  $input
     * @param  OutputInterface $output
     * @return
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $start= microtime(true);

        $mq = $this->getContainer()->get('acceseo.moonmetrics.mq');
        $proxy = $this->getContainer()->get('acceseo.videoapi.youtube.proxy');
        
        $msgs = $mq->popDiscoverChannels();
        if($msgs == null) return;

        $channel_ids = array();
        foreach ($msgs as $key => $m) {
            if($m){
                $channel_ids[] = $m->id;
            }
        }

        $output->writeln("[Perform:channel:discover] #".implode(",", $channel_ids));
        
        $proxy->discoverChannelsByIdBatch($channel_ids);

        $end = microtime(true);
        $output->writeln(($end-$start)." s");
    }
}
