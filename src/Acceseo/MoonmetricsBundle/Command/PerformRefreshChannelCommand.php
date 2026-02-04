<?php

namespace Acceseo\MoonmetricsBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class PerformRefreshChannelCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('Moonmetrics:perform:channel:refresh')
            ->setDescription('Performs refresh operation on first queued channel')
            ->addOption('no-videos',null,InputOption::VALUE_NONE, 'If set, the task will not refresh videos data')
        ;
    }
    /**
     * Pops one job from channels:refresh queue, refreshes the channel and channel statistics and queries youtube 
     * api to get all its videos ids, pushes all videos ids to the videos index job queue.
     * @param  InputInterface  $input
     * @param  OutputInterface $output
     * @return
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $start= microtime(true);

        $em = $this->getContainer()->get('doctrine')->getManager();
        $mq = $this->getContainer()->get('acceseo.moonmetrics.mq');
        $proxy = $this->getContainer()->get('acceseo.videoapi.youtube.proxy');
        $priority = 5;

        $msgs = $mq->popRefreshChannels();
        if($msgs == null) return;

        $channel_ids = array();
        foreach ($msgs as $key => $m) {
            if($m){
                $channel_ids[] = $m->id;
            }
        }
        
//        $output->writeln("[Perform:channel:refresh] #".implode(",", $channel_ids));
        $proxy->indexChannelsByIdBatch($channel_ids);
        
         if (!$input->getOption('no-videos')) {
            $data = $proxy->getChannelUploadsPlaylistIdsBatch($channel_ids);
            $mq->pushIndexPlaylists($data, $priority);
        }
        
        $end = microtime(true);
//        $output->writeln(($end-$start)." s");
    }
}
