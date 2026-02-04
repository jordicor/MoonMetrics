<?php

namespace Acceseo\MoonmetricsBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class IndexallCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('Moonmetrics:indexall')
            ->setDescription('Index all data from a channel')
            ->addArgument('channel', InputArgument::REQUIRED, 'channel user, title or id')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $q = $input->getArgument('channel');
        $proxy = $this->getContainer()->get('acceseo.videoapi.youtube.proxy');
        $channel = $proxy->getChannelEntity($q);
        if($channel == null) die("Channel not found");
        $output->writeln("[Fetching Channel#".$channel->getPlatformChannelId()."]");
        $start= microtime(true);
        $proxy->indexChannelById($channel->getPlatformChannelId(), null, true);
        $data = $proxy->getAllChannelVideos($channel->getPlatformChannelId(), true);
        $end = microtime(true);
        if($data){
            $output->writeln("[Channel#".$channel->getPlatformChannelId()."]: 100% indexed. Took: ".($end-$start)." s");
        }  else{
             $output->writeln("[Channel#".$channel->getPlatformChannelId()."]: Not sure if everything went ok. Took: ".($end-$start)." s");
        }
    }
}
