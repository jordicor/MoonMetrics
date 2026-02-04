<?php

namespace Acceseo\MoonmetricsBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;

class AsyncIndexallCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('Moonmetrics:asyncindexall')
            ->setDescription('Async.Index all data from a channel')
            ->addArgument('channel', InputArgument::REQUIRED, 'channel user, title or id')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $q = $input->getArgument('channel');
        $process = new Process('nohup php '. $this->getContainer()->get('kernel')->getRootDir() .'/console Moonmetrics:indexall '.$q.' &');
        $process->start();
        $process->setTimeout(null);
        sleep(2);
    }
}
