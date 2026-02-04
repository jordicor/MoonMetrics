<?php

namespace Acceseo\MoonmetricsBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class RequestIndexallCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('Moonmetrics:request:channel:indexall')
            ->setDescription('Requests Index all data from a channel')
            ->addArgument('channel', InputArgument::REQUIRED, 'channel id')
        ;
    }

    /**
     * Indexes channel and channel statistics and queries youtube api to get all its videos ids,
     * pushes all videos ids to the videos index job queue.
     * @param  InputInterface  $input
     * @param  OutputInterface $output
     * @return
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $start= microtime(true);
        $channel_id = $input->getArgument('channel');
        $proxy = $this->getContainer()->get('acceseo.videoapi.youtube.proxy');
        $mq = $this->getContainer()->get('acceseo.moonmetrics.mq');
        $priority = 5;

        $output->writeln("[Request:channel:indexall] #".$channel_id);

        $proxy->indexChannelById($channel_id, null, true);
        $data = $proxy->getAllChannelVideosIds($channel_id);
        $output->writeln(count($data)." videos");
        $mq->pushIndexVideos($data, $priority);

        $end = microtime(true);
        $output->writeln(($end-$start)." s");
    }
}
