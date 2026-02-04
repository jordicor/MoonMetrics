<?php

namespace Acceseo\MoonmetricsBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class RefreshCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('Moonmetrics:refresh')
            ->setDescription('Get fresh data from every indexed video')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $em = $this->getContainer()->get('doctrine')->getManager();
        $channels = $em->getRepository('AcceseoMoonmetricsBundle:Channel')->findBy(array());
        $proxy = $this->getContainer()->get('acceseo.videoapi.youtube.proxy');
        $output->writeln("Processing ".count($channels)." channels");
        foreach ($channels as $key => $channel) {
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
}
