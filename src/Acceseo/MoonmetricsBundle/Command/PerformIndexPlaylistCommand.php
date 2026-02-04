<?php

namespace Acceseo\MoonmetricsBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class PerformIndexPlaylistCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('Moonmetrics:perform:playlist:index')
            ->setDescription('Performs index operation on first queued playlist')
        ;
    }

    /**
     * Pops one job from playlists:index queue.
     * @param  InputInterface  $input
     * @param  OutputInterface $output
     * @return
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $start = microtime(true);

        $mq = $this->getContainer()->get('acceseo.moonmetrics.mq');
        $proxy = $this->getContainer()->get('acceseo.videoapi.youtube.proxy');
        $priority = 5;
        
        $msgs = $mq->popIndexPlaylist();
        $msg = null;
        if($msgs == null) return;
        if(count($msgs) > 0){
            $msg = $msgs[0];
            $output->writeln("[Perform:playlist:index] #".$msg->id);
            $data = $proxy->getPlaylistItemsIds($msg->id);
            $mq->pushIndexVideos($data, $priority);
        }

        $end = microtime(true);
        $output->writeln(($end-$start)." s");
    }
}