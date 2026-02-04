<?php

namespace Acceseo\MoonmetricsBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class PerformIndexChannelCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('Moonmetrics:perform:channel:index')
            ->setDescription('Performs index operation on first queued channl')
        ;
    }

    /**
     * Pops one job from channels:index queue, indexes the batch of channels.
     * @param  InputInterface  $input
     * @param  OutputInterface $output
     * @return
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $start= microtime(true);

        $mq = $this->getContainer()->get('acceseo.moonmetrics.mq');
        $proxy = $this->getContainer()->get('acceseo.videoapi.youtube.proxy');
        
        $msgs = $mq->popIndexChannels();
        if($msgs == null) return;

        $channel_ids = array();
        foreach ($msgs as $key => $m) {
            if($m){
                $channel_ids[] = $m->id;
            }
        }

        $output->writeln("[Perform:channel:index] #".implode(",", $channel_ids));
        
        $proxy->indexChannelsByIdBatch($channel_ids);

        $end = microtime(true);
        $output->writeln(($end-$start)." s");
    }
}
