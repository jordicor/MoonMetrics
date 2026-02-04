<?php

namespace Acceseo\MoonmetricsBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Platform
 *
 * @ORM\Table()
 * @ORM\Entity
 */
class Platform
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=255)
     */
    private $name;

    /**
     * @var string
     *
     * @ORM\Column(name="url", type="string", length=255)
     */
    private $url;

    /**
     * @var string
     *
     * @ORM\Column(name="logo_url", type="string", length=255)
     */
    private $logo_url;

    /**
    * @var Channel
    *
    * @ORM\OneToMany(targetEntity="Channel", mappedBy="platform")
    */
    private $channels;

    /**
    * @var Video
    *
    * @ORM\OneToMany(targetEntity="Video", mappedBy="platform")
    */
    private $videos;

    /**
    * @var string
    *
    * @ORM\Column(name="channel_base_url", type="string", length=255)
    */
    private $channel_base_url;

    /**
    * @var string
    *
    * @ORM\Column(name="video_base_url", type="string", length=255)
    */
    private $video_base_url;

    /**
     * @ORM\OneToMany(targetEntity="Uploader", mappedBy="platform")
     */
    private $uploaders;
    
    /**
     * Get id
     *
     * @return integer 
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set name
     *
     * @param string $name
     * @return Platform
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name
     *
     * @return string 
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set url
     *
     * @param string $url
     * @return Platform
     */
    public function setUrl($url)
    {
        $this->url = $url;

        return $this;
    }

    /**
     * Get url
     *
     * @return string 
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * Set logo_url
     *
     * @param string $logo_url
     * @return Platform
     */
    public function setLogoUrl($logo_url)
    {
        $this->logo_url = $logo_url;

        return $this;
    }

    /**
     * Get logo_url
     *
     * @return string 
     */
    public function getLogoUrl()
    {
        return $this->logo_url;
    }
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->channels = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Add channels
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Channel $channels
     * @return Platform
     */
    public function addChannel(\Acceseo\MoonmetricsBundle\Entity\Channel $channels)
    {
        $this->channels[] = $channels;

        return $this;
    }

    /**
     * Remove channels
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Channel $channels
     */
    public function removeChannel(\Acceseo\MoonmetricsBundle\Entity\Channel $channels)
    {
        $this->channels->removeElement($channels);
    }

    /**
     * Get channels
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getChannels()
    {
        return $this->channels;
    }

    /**
     * Add videos
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Video $videos
     * @return Platform
     */
    public function addVideo(\Acceseo\MoonmetricsBundle\Entity\Video $videos)
    {
        $this->videos[] = $videos;

        return $this;
    }

    /**
     * Remove videos
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Video $videos
     */
    public function removeVideo(\Acceseo\MoonmetricsBundle\Entity\Video $videos)
    {
        $this->videos->removeElement($videos);
    }

    /**
     * Get videos
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getVideos()
    {
        return $this->videos;
    }

    /**
     * Set channel_base_url
     *
     * @param string $channelBaseUrl
     * @return Platform
     */
    public function setChannelBaseUrl($channelBaseUrl)
    {
        $this->channel_base_url = $channelBaseUrl;

        return $this;
    }

    /**
     * Get channel_base_url
     *
     * @return string 
     */
    public function getChannelBaseUrl()
    {
        return $this->channel_base_url;
    }

    /**
     * Set video_base_url
     *
     * @param string $videoBaseUrl
     * @return Platform
     */
    public function setVideoBaseUrl($videoBaseUrl)
    {
        $this->video_base_url = $videoBaseUrl;

        return $this;
    }

    /**
     * Get video_base_url
     *
     * @return string 
     */
    public function getVideoBaseUrl()
    {
        return $this->video_base_url;
    }

    /**
     * Add uploaders
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Uploader $uploaders
     * @return Platform
     */
    public function addUploader(\Acceseo\MoonmetricsBundle\Entity\Uploader $uploaders)
    {
        $this->uploaders[] = $uploaders;

        return $this;
    }

    /**
     * Remove uploaders
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Uploader $uploaders
     */
    public function removeUploader(\Acceseo\MoonmetricsBundle\Entity\Uploader $uploaders)
    {
        $this->uploaders->removeElement($uploaders);
    }

    /**
     * Get uploaders
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getUploaders()
    {
        return $this->uploaders;
    }
}
