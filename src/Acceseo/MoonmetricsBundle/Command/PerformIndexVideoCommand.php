<?php

namespace Acceseo\MoonmetricsBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class PerformIndexVideoCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('Moonmetrics:perform:video:index')
            ->setDescription('Performs index operation on first queued video')
        ;
    }

    /**
     * Pops one job from videos:index queue, indexes the batch of videos.
     * @param  InputInterface  $input
     * @param  OutputInterface $output
     * @return
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $start= microtime(true);

        $mq = $this->getContainer()->get('acceseo.moonmetrics.mq');
        $proxy = $this->getContainer()->get('acceseo.videoapi.youtube.proxy');
        
        $msgs = $mq->popIndexVideos();
        if($msgs == null) return;

        $video_ids = array();
        foreach ($msgs as $key => $m) {
            if($m){
                $video_ids[] = $m->id;
            }
        }

        $output->writeln("[Perform:video:index] #".implode(",", $video_ids));
        $proxy->indexVideosBatch($video_ids);

        $end = microtime(true);
        $output->writeln(($end-$start)." s");
    }
}