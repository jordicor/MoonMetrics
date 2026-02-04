<?php

namespace Acceseo\MoonmetricsBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class GenerateSitemapCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('Moonmetrics:sitemap:generate')
            ->setDescription('Generates the sitemap')
        ;
    }

    /**
     * Queries all channels from the database and generates the sitemap
     * @param  InputInterface  $input
     * @param  OutputInterface $output
     * @return
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $em = $this->getContainer()->get('doctrine')->getManager();
        $router = $this->getContainer()->get('router');
        $url_prefix = 'http://moonmetrics.com';
        $sitemaps_route = "/enjcdczkvouvnfce/";
        $sitemaps_url = "/enjcdczkvouvnfce";
        $now = new \DateTime('now');
        $now_ts = $now->format('c');

        $start = microtime(true);

        $countQuery = $em->createQuery("SELECT count(c.id) FROM AcceseoMoonmetricsBundle:Channel c");
        $count = $countQuery->execute(array(), \Doctrine\ORM\Query::HYDRATE_SINGLE_SCALAR);

        $index = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"/>');

        $last_id = 0;
        $step = 50000;
        $n = 0;
        $ratio = 10;
        for ($i=0; $i < $count; $i += $step) {
            $urlset = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset/>');
            $urlset->addAttribute('xmlns:xsi',"http://www.w3.org/2001/XMLSchema-instance");
            $urlset->addAttribute('xsi:schemaLocation',"http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd");
            $urlset->addAttribute('xmlns',"http://www.sitemaps.org/schemas/sitemap/0.9");
            
            for ($j=0; $j < $ratio; $j++) { 
                $query = $em->createQuery("SELECT c.id, c.canonical_title, c.last_scrapped FROM AcceseoMoonmetricsBundle:Channel c WHERE c.id > :last_id")
                                ->setMaxResults($step/$ratio);
                $channels = $query->execute(array(':last_id' => $last_id), \Doctrine\ORM\Query::HYDRATE_ARRAY);
                foreach ($channels as $key => $channel) {
                    $url = $urlset->addChild('url');
                    $url->addChild('loc',$url_prefix.$router->generate('youtube_c', array('q' => str_replace('/','',$channel['canonical_title']))));
                    $url->addChild('lastmod', $channel['last_scrapped']->format('c'));
                    $url->addChild('changefreq','daily');
                    $url->addChild('priority','1');
                }
                if(count($channels)){
                    $last_id = $channels[count($channels) - 1]['id'];
                }
            }
            file_put_contents(__DIR__.'/../../../../httpdocs'.$sitemaps_route.'sitemap-'.$n.'.xml', $urlset->asXML());
            $smap = $index->addChild('sitemap');
            $smap->addChild('loc',$url_prefix.$sitemaps_route.'sitemap-'.$n.'.xml');
            $smap->addChild('lastmod',$now_ts);
            $n = $n+1;
        }

/*        
        $countQuery = $em->createQuery("SELECT count(v.id) FROM AcceseoMoonmetricsBundle:Video v");
        $count = $countQuery->execute(array(), \Doctrine\ORM\Query::HYDRATE_SINGLE_SCALAR);

        $last_id = 0;
        for ($i=0; $i < $count; $i += $step) {
            for ($j=0; $j < $ratio; $j++) { 
                $urlset = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset/>');
                $urlset->addAttribute('xmlns:xsi',"http://www.w3.org/2001/XMLSchema-instance");
                $urlset->addAttribute('xsi:schemaLocation',"http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd");
                $urlset->addAttribute('xmlns',"http://www.sitemaps.org/schemas/sitemap/0.9");

                $query = $em->createQuery("SELECT v.id, v.platform_video_id, v.last_scrapped FROM AcceseoMoonmetricsBundle:Video v WHERE v.id > :last_id")
                                ->setMaxResults($step/$ratio);
                $videos = $query->execute(array(':last_id' => $last_id), \Doctrine\ORM\Query::HYDRATE_ARRAY);
                foreach ($videos as $key => $video) {
                    $url = $urlset->addChild('url');
                    $url->addChild('loc',$url_prefix.$sitemaps_url.$router->generate('youtube_v', array('video_id' => str_replace('/','',$video['platform_video_id']))));
                    $url->addChild('lastmod', $video['last_scrapped']->format('c'));
                    $url->addChild('changefreq','weekly');
                    $url->addChild('priority','1');
                }
                if(count($videos)){
                    $last_id = $videos[count($videos) - 1]['id'];
                }
            }
            file_put_contents(__DIR__.'/../../../../httpdocs'.$sitemaps_route.'sitemap-'.$n.'.xml', $urlset->asXML());
            $n = $n+1;
            $smap = $index->addChild('sitemap');
            $smap->addChild('loc',$url_prefix.$sitemaps_route.'sitemap-'.$n.'.xml');
            $smap->addChild('lastmod',$now_ts);
        }
*/        
        file_put_contents(__DIR__.'/../../../../httpdocs'.$sitemaps_route.'sitemap.xml', $index->asXML());
       
    }
        
}
