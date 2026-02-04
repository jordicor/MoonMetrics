<?php

namespace Acceseo\MoonmetricsBundle\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Response;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Acceseo\MoonmetricsBundle\Entity\Channel;
use Acceseo\MoonmetricsBundle\Entity\Video;

use Symfony\Component\Stopwatch\Stopwatch;


/**
 * Channel controller.
 *
 * @Route("/")
 */
class DefaultController extends Controller
{

    /**
     * 
     * @Route("/", name="home")
     * @Method("GET")
     * @Template("AcceseoMoonmetricsBundle:Default:index.html.twig")
     */
    public function indexAction($registration_confirmed=null)
    {
/*    	
        $response = new Response();

        // mark the response as either public or private
        $response->setPublic();

        // set the private or shared max age
        $response->setMaxAge(600);
        $response->setSharedMaxAge(600);
        
        $proxy = $this->get('acceseo.videoapi.youtube.proxy');
        $info = array();
        $em = $this->getDoctrine()->getManager();
        $video = null;

        $count = $em->createQuery("SELECT count(v.id) FROM AcceseoMoonmetricsBundle:Video v")
        ->getSingleScalarResult();
        
        $count = (int)$count;
        
        $id_v = rand(0,$count-1);

        $video = $em->getRepository('AcceseoMoonmetricsBundle:Video')->createQueryBuilder('v')
        ->setMaxResults(1)
        ->setFirstResult($id_v)
        ->getQuery()->getResult()[0];

        $channel = $em->getRepository('AcceseoMoonmetricsBundle:Channel')->createQueryBuilder('c')
            ->where('c.id = :channel')
            ->setParameter('channel', 7076)
            ->setMaxResults(1)
            ->getQuery()->getResult()[0];

        $last_statistics = $em->getRepository('AcceseoMoonmetricsBundle:ChannelStatistics')->createQueryBuilder('cs')
            ->where('cs.channel = :channel')
            ->orderBy('cs.id', 'DESC')
            ->setParameter('channel', $channel)
            ->setMaxResults(1)
            ->getQuery()->getResult()[0]->getStatisticsArray();

        $timestamp = new \DateTime("-1 month");
        $last_month_statistics = $em->getRepository('AcceseoMoonmetricsBundle:ChannelStatistics')->createQueryBuilder('cs')
            ->where('cs.channel = :channel')
            ->andWhere('cs.timestamp >= :timestamp')
            ->setParameter('channel', $channel)
            ->setParameter('timestamp', $timestamp->format('Y-m-d'))
            ->orderBy('cs.timestamp', 'ASC')
            ->getQuery()->getResult();

        $last_month_statistics = (count($last_month_statistics) ? $last_month_statistics[0] : $last_statistics);
        $last_month_views = $last_statistics['viewCount'] - $last_month_statistics->getViewCount();
        $last_month_subscribers = $last_statistics['subscriberCount'];

        $info['last_month_estimation'] = array('min' => $last_month_views/1000*0.5, 'max' => $last_month_views/1000*5);
        $info['last_month_subscribers'] = $last_month_subscribers;
        $info['last_month_views'] = $last_month_views;
        $info['registration_confirmed'] = $registration_confirmed;
        $info['video'] = $video->getPlatformVideoId();
        
        return $this->render('AcceseoMoonmetricsBundle:Default:index.html.twig', $info, $response);
*/
    }

    /**
     * @Route("/youtube/stats/c/{q}", defaults={"status" = "cached"}, name = "youtube_c")
     * @Route("/youtube/stats/c/{q}/fresh", defaults={"status" = "fresh"}, name = "youtube_c_fresh")
     * @Template("AcceseoMoonmetricsBundle:Channel:index.html.twig")
     */
    public function channelAction($q, $status)
    {

/*      $response = new Response();

        // mark the response as either public or private
        $response->setPublic();

        // set the private or shared max age
        $response->setMaxAge(600);
        $response->setSharedMaxAge(600);

            $em = $this->getDoctrine()->getManager();
            $query = $em->createQuery('SELECT v
               FROM Acceseo\MoonmetricsBundle\Entity\Video v,
               Acceseo\MoonmetricsBundle\Entity\Channel c
               WHERE v.channel = c and c.platform_channel_id = :q ORDER BY v.id ASC')
            ->setParameter('q', $q)
            ->setMaxResults(1);
            $video = $query->getOneOrNullResult();
            if($video){
                $lastvideoid = $video->getPlatformVideoId();
            }
    return $lastvideoid;
//        return $this->render('AcceseoMoonmetricsBundle:Channel:index.html.twig',$lastvideoid,$response);
*/
    }


    /**
     * 
     * @Route("/delfos111/{action}", name="delfos111")
     * @Method("GET")
     * @Template()
     */
    public function delfos111Action($action=null)
    {
        $res = array();
        if($action == 'stats'){
            $date = new \DateTime();
            $redis = $this->container->get('snc_redis.default');
            $res['redis'] = array();
            foreach ($redis->keys('*') as $queue) {
		if(strpos($queue, 'rank:') !== false){
			continue;
		}
                if(strpos($queue, 'unique') !== false){
                    $res['redis'][$queue] = $redis->scard($queue);
                } else {
                    $res['redis'][$queue] = $redis->llen($queue);
                }
            }
            print '<!DOCTYPE html><html><head><style>table, th, td {border: 1px solid black;}</style><title></title></head><body>';
            print '<h1>'.$date->format('d-m-Y H:i:s').'</h1>';
            print '<h1>Redis</h1>';
            print '<table>';
                print '<tr><td>Queue</td><td>Items</td></tr>';
            foreach ($res['redis'] as $key => $value) {
                print '<tr><td>'. $key .'</td><td>'.$value.'</td></tr>';
            }
            print '</table>';

            $em = $this->getDoctrine()->getManager();
            $query = $em->createQuery('SELECT COUNT(v.id) FROM Acceseo\MoonmetricsBundle\Entity\Video v');
            $res['mysql']['entities']['videos'] = $query->getSingleScalarResult();
            $query = $em->createQuery('SELECT COUNT(c.id) FROM Acceseo\MoonmetricsBundle\Entity\Channel c');
            $res['mysql']['entities']['channels'] = $query->getSingleScalarResult();

            $query = $em->createQuery('SELECT COUNT(v.id) FROM Acceseo\MoonmetricsBundle\Entity\VideoStatistics v');
            $res['mysql']['stats']['videos'] = $query->getSingleScalarResult();
            $query = $em->createQuery('SELECT COUNT(cs.id) FROM Acceseo\MoonmetricsBundle\Entity\ChannelStatistics cs');
            $res['mysql']['stats']['channels'] = $query->getSingleScalarResult();
            // $query = $em->createQuery('SELECT COUNT(cs.id) FROM Acceseo\MoonmetricsBundle\Entity\ChannelStatistics cs where cs.timestamp > CURRENT_DATE()');
            $query = $em->createQuery("SELECT COUNT(cs.id) FROM Acceseo\MoonmetricsBundle\Entity\ChannelStatistics cs where cs.timestamp > CONCAT(DATE_SUB(CURRENT_DATE(),1,'day'), ' 18:00:00')");
            $res['mysql']['stats']['channelsToday'] = $query->getSingleScalarResult();
            

            print '<h1>MySQL</h1>';
            print '<h2>Entities</h2>';
            print '<table>';
                print '<tr><td>Entity</td><td>Items</td></tr>';
            foreach ($res['mysql']['entities'] as $key => $value) {
                print '<tr><td>'. $key .'</td><td>'.$value.'</td></tr>';
            }
            print '</table>';

            print '<h2>Statistics</h2>';
            print '<table>';
                print '<tr><td>Entity</td><td>Items</td></tr>';
            foreach ($res['mysql']['stats'] as $key => $value) {
                print '<tr><td>'. $key .'</td><td>'.$value.'</td></tr>';
            }
            print '</table>';
        }
        die();
    }
    

    /**
     *
     * @Route("/youtube/top/{topn}/youtubers", name = "rankings")
     * @Route("/youtube/top/{topn}/youtubers/{bymost}", name = "rankings")
     * @Method("GET")
     * @Template("AcceseoMoonmetricsBundle:Rankings:index.html.twig")
     */
    public function RankingsAction($topn=10, $bymost='mostviewed')
    {
   		if ($bymost == 'mostviewed') {
   			$bymost = 'view_count';
   		} else {
   			if ($bymost == 'mostsubscribed') {
   				$bymost = 'subscriber_count';
   			} else {
   				throw $this->createNotFoundException('Wrong Ranking Parameter');
   			}
   		}
    	
   		if (($topn != '10') && ($topn != '50') && ($topn != '100')) {
   			throw $this->createNotFoundException('Not Found');
   		}   
   		
    	if($this->container->get( 'kernel' )->getEnvironment() == 'dev'){
    		$stopwatch = $this->container->get('debug.stopwatch');
    	} else {
    		$stopwatch = new Stopwatch();
    	}
    	 
    	$rankings = $this->get('acceseo.moonmetrics.ranking');    	
    	$stopwatch->start('rankings');
    	$info['rankings']['subscriberCount'] = $rankings->getSubscriberRanking($bymost, $topn-1);
    	$info['rankings']['subscriberCount_past'] = $rankings->getSubscriberRanking($bymost.'_past', $topn-1);
    	$info['rankings']['topn'] = $topn;
    	$stopwatch->stop('rankings');
    	     	
        return $this->render('AcceseoMoonmetricsBundle:Rankings:index.html.twig', $info);
    	
    }    
        
}


