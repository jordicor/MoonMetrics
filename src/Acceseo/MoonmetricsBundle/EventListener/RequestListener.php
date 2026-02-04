<?php

namespace Acceseo\MoonmetrIcsBundle\EventListener;

use Symfony\Component\HttpKernel\Event\GetResponseEvent;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Session\Session;
use Acceseo\MoonmetrIcsBundle\Entity\DataRequest;
use Doctrine\ORM\EntityManager;
use Symfony\Component\DependencyInjection\Container;

class RequestListener
{
    private $router;
    private $container;
    private $session;
    private $em;
    private $restrictedRoutes;
    private $restrictedParams;

    public function __construct($router, $container, $session, EntityManager $entityManager)
    {
        $this->router = $router;
        $this->container = $container;       
        $this->session = $session;
        $this->em = $entityManager;
        $this->restrictedRoutes = array('_indexall', '_fresh');
        $this->restrictedParams = array('status');
    }

    public function onKernelRequest(GetResponseEvent $event)
    {
        $request = $event->getRequest();
        $status = $request->attributes->get('status');
        $routeName = $this->container->get('request')->get('_route');
        $ip = $request->getClientIp();
        $user = ($this->container->get('security.context')->getToken() ? $this->container->get('security.context')->getToken()->getUser() : null);
        if(is_string($user)) $user = null; //if user didn't sign in getUser will return string 'anon.'

        /*if($this->isRestrictedRoute($routeName)){
            if($this->accessIsGranted($ip)){
                $this->createDataRequest($ip, $user);
            } else {
                $this->session->getFlashBag()->add('danger', 'layout.danger.maximum.fresh.requests.reached');
                $params = $this->container->get('request')->get('_route_params');
                $this->redirectToNonRestrictedRoute($event, $routeName, $params);
            }
        }*/
    }

    private function createDataRequest($ip, $user)
    {
        $dr = new DataRequest();
        $dr->setIp($ip);
        $dr->setUser($user);
        $this->em->persist($dr);
        $this->em->flush();
    }

    private function accessIsGranted($ip)
    {
        $last_accesses = $this->em->getRepository('AcceseoMoonmetricsBundle:DataRequest') -> findBy(array('ip' =>$ip), array('id' => 'DESC'));
        $last_access = (count($last_accesses) ? $last_accesses[0] : null);
        //first access or first within last week
        return ($last_accesses ==  null || $last_access->getTimestamp() < new \DateTime(date("Y-m-d",strtotime("-1 week"))));
    }

    private function redirectToNonRestrictedRoute($event, $routeName, $params)
    {
        $routeName = $this->getNonRestrictedRoute($routeName);
        $params = $this->getNonRestrictedParams($params);
        $url = $this->router->generate($routeName, $params);
        return $event->setResponse(new RedirectResponse($url)); 
    }

    private function isRestrictedRoute($routeName)
    {
        foreach ($this->restrictedRoutes as $key => $value) {
            //if ends with a restricted route (useful for full routes or suffixes like _fresh)
            if(substr($routeName, -strlen($value)) === $value){
                return true;
            }
        }
        return false;
    }

    private function getNonRestrictedRoute($routeName)
    {
        foreach ($this->restrictedRoutes as $key => $value) {
            $routeName = str_replace($value, '', $routeName);
        }
        return $routeName;
    }

    private function getNonRestrictedParams($params)
    {
        foreach ($this->restrictedParams as $key => $value) {
            unset($params[$value]);
        }
        return $params;
    }
}

