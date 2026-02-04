<?php

namespace Acceseo\MoonmetricsBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Channel
 *
 * @ORM\Table()
 * @ORM\Entity
 * @ORM\HasLifecycleCallbacks
 */
class Channel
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
     * @ORM\Column(type="datetime")
     */
    protected $created_at;

    /**
     * @ORM\Column(type="datetime")
     */
    protected $modified_at;

    /**
     * @ORM\Column(type="string", nullable=false, length=255)
     * @ASSERT\NotBlank
     */
    protected $title;

    /**
     * @ORM\Column(type="string", nullable=false, length=255, unique = true)
     * @ASSERT\NotBlank
     */
    protected $canonical_title;

    /**
     * @ORM\Column(type="string", nullable=true, length=1024)
     */
    protected $description;

    /**
     *@ORM\Column(type="text", nullable=true)
     */
    protected $thumbnail;

    /**
     * @ORM\ManyToOne(targetEntity="Platform", inversedBy="channels")
     */
    protected $platform;

    /**
    * @var ChannelStatistics
    *
    * @ORM\OneToMany(targetEntity="ChannelStatistics", mappedBy="channel")
    */
    private $channel_statistics;

    /**
     * @ORM\Column(type="string", nullable=false, length=100, unique = true)
     * @ASSERT\NotBlank
     */
    protected $platform_channel_id;

    /**
     * @ORM\Column(type="datetime")
     */
    protected $published_at;

    /**
     * @ORM\Column(type="datetime")
     */
    protected $last_scrapped;

    /**
     * @ORM\ManyToOne(targetEntity="Uploader", inversedBy="channels")
     */
    protected $uploader;

    /**
    * @var Video
    *
    * @ORM\OneToMany(targetEntity="Video", mappedBy="channel")
    */
    private $videos;

    /**
     * @ORM\ManyToMany(targetEntity="Channel", mappedBy="featuredChannels")
     **/
    private $backlinks;

    /**
     * @ORM\ManyToMany(targetEntity="Channel", inversedBy="backlinks")
     * @ORM\JoinTable(name="featuredChannels",
     *      joinColumns={@ORM\JoinColumn(name="channel_id", referencedColumnName="id")},
     *      inverseJoinColumns={@ORM\JoinColumn(name="featured_channel_id", referencedColumnName="id")}
     *      )
     **/
    private $featuredChannels;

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
     * @ORM\PrePersist
     * @ORM\PreUpdate
     */
    public function updatedTimestamps()
    {
        $this->setModifiedAt(new \DateTime(date('Y-m-d H:i:s')));

        if($this->getCreatedAt() == null)
        {
            $this->setCreatedAt(new \DateTime(date('Y-m-d H:i:s')));
        }
    }

    /**
     * Set created_at
     *
     * @param \DateTime $createdAt
     * @return Channel
     */
    public function setCreatedAt($createdAt)
    {
        $this->created_at = $createdAt;

        return $this;
    }

    /**
     * Get created_at
     *
     * @return \DateTime 
     */
    public function getCreatedAt()
    {
        return $this->created_at;
    }

    /**
     * Set modified_at
     *
     * @param \DateTime $modifiedAt
     * @return Channel
     */
    public function setModifiedAt($modifiedAt)
    {
        $this->modified_at = $modifiedAt;

        return $this;
    }

    /**
     * Get modified_at
     *
     * @return \DateTime 
     */
    public function getModifiedAt()
    {
        return $this->modified_at;
    }

    /**
     * Set title
     *
     * @param string $title
     * @return Channel
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Get title
     *
     * @return string 
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
    * Get channel url
    *
    * @return string
    */
    public function getChannelUrl()
    {
        $platform_channel_id = $this->getPlatformChannelId();
     	$base = $this->getPlatform()->getChannelBaseUrl();
        return $base.$platform_channel_id;
    }

    /**
     * Set canonical_title
     *
     * @param string $canonicalTitle
     * @return Channel
     */
    public function setCanonicalTitle($canonicalTitle)
    {
        $this->canonical_title = $canonicalTitle;

        return $this;
    }

    /**
     * Get canonical_title
     *
     * @return string 
     */
    public function getCanonicalTitle()
    {
        return $this->canonical_title;
    }

    /**
     * Set platform
     *
     * @param string $platform
     * @return Channel
     */
    public function setPlatform($platform)
    {
        $this->platform = $platform;

        return $this;
    }

    /**
     * Get platform
     *
     * @return string 
     */
    public function getPlatform()
    {
        return $this->platform;
    }

    /**
     * Set platform_channel_id
     *
     * @param string $platformChannelId
     * @return Channel
     */
    public function setPlatformChannelId($platformChannelId)
    {
        $this->platform_channel_id = $platformChannelId;

        return $this;
    }

    /**
     * Get platform_channel_id
     *
     * @return string 
     */
    public function getPlatformChannelId()
    {
        return $this->platform_channel_id;
    }

    /**
     * Set published_at
     *
     * @param \DateTime $publishedAt
     * @return Channel
     */
    public function setPublishedAt($publishedAt)
    {
        $this->published_at = $publishedAt;

        return $this;
    }

    /**
     * Get published_at
     *
     * @return \DateTime 
     */
    public function getPublishedAt()
    {
        return $this->published_at;
    }

    /**
     * Set last_scrapped
     *
     * @param \DateTime $lastScrapped
     * @return Channel
     */
    public function setLastScrapped($lastScrapped)
    {
        $this->last_scrapped = $lastScrapped;

        return $this;
    }

    /**
     * Get last_scrapped
     *
     * @return \DateTime 
     */
    public function getLastScrapped()
    {
        return $this->last_scrapped;
    }

    /**
     * Set description
     *
     * @param string $description
     * @return Channel
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get description
     *
     * @return string 
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set thumbnail
     *
     * @param string $thumbnail
     * @return Channel
     */
    public function setThumbnail($thumbnail)
    {
        $this->thumbnail = $thumbnail;

        return $this;
    }

    /**
     * Get thumbnail
     *
     * @return string 
     */
    public function getThumbnail()
    {
        return $this->thumbnail;
    }
    public function getSnippetArray()
    {
        $snippet = array(
                    'description' => $this->getDescription(),
                    'publishedAt' => $this->getPublishedAt(),
                    'title' => $this->getTitle(),
                    'thumbnail' =>  $this->getThumbnail()
                );
        return $snippet;
    }
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->channel_statistics = new \Doctrine\Common\Collections\ArrayCollection();
        $this->featuredChannels = new \Doctrine\Common\Collections\ArrayCollection();
        $this->baclkinks = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Add channel_statistics
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\ChannelStatistics $channelStatistics
     * @return Channel
     */
    public function addChannelStatistic(\Acceseo\MoonmetricsBundle\Entity\ChannelStatistics $channelStatistics)
    {
        $this->channel_statistics[] = $channelStatistics;

        return $this;
    }

    /**
     * Remove channel_statistics
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\ChannelStatistics $channelStatistics
     */
    public function removeChannelStatistic(\Acceseo\MoonmetricsBundle\Entity\ChannelStatistics $channelStatistics)
    {
        $this->channel_statistics->removeElement($channelStatistics);
    }

    /**
     * Get channel_statistics
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getChannelStatistics()
    {
        return $this->channel_statistics;
    }
    /**
     * Get latest channel_statistics
     *
     * @return \Acceseo\MoonmetricsBundle\Entity\ChannelStatistics
     */
    public function getLatestChannelStatistics()
    {
        if(count($this->channel_statistics) > 0){
            return $this->channel_statistics->get(count($this->channel_statistics)-1);
        } else {
            return null;
        }
    }

    /**
     * Add videos
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Video $videos
     * @return Channel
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
     * Set uploader
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Uploader $uploader
     * @return Channel
     */
    public function setUploader(\Acceseo\MoonmetricsBundle\Entity\Uploader $uploader = null)
    {
        $this->uploader = $uploader;

        return $this;
    }

    /**
     * Get uploader
     *
     * @return \Acceseo\MoonmetricsBundle\Entity\Uploader 
     */
    public function getUploader()
    {
        return $this->uploader;
    }

    /**
     * Add baclkinks
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Channel $baclkinks
     * @return Channel
     */
    public function addBaclkink(\Acceseo\MoonmetricsBundle\Entity\Channel $baclkinks)
    {
        $this->baclkinks[] = $baclkinks;

        return $this;
    }

    /**
     * Remove baclkinks
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Channel $baclkinks
     */
    public function removeBaclkink(\Acceseo\MoonmetricsBundle\Entity\Channel $baclkinks)
    {
        $this->baclkinks->removeElement($baclkinks);
    }

    /**
     * Get baclkinks
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getBaclkinks()
    {
        return $this->baclkinks;
    }

    /**
     * Add featuredChannels
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Channel $featuredChannels
     * @return Channel
     */
    public function addFeaturedChannel(\Acceseo\MoonmetricsBundle\Entity\Channel $featuredChannels)
    {
        $this->featuredChannels[] = $featuredChannels;

        return $this;
    }

    /**
     * Remove featuredChannels
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Channel $featuredChannels
     */
    public function removeFeaturedChannel(\Acceseo\MoonmetricsBundle\Entity\Channel $featuredChannels)
    {
        $this->featuredChannels->removeElement($featuredChannels);
    }

    /**
     * Get featuredChannels
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getFeaturedChannels()
    {
        return $this->featuredChannels;
    }
    public function emptyFeaturedChannels()
    {
        $this->featuredChannels = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Add backlinks
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Channel $backlinks
     * @return Channel
     */
    public function addBacklink(\Acceseo\MoonmetricsBundle\Entity\Channel $backlinks)
    {
        $this->backlinks[] = $backlinks;

        return $this;
    }

    /**
     * Remove backlinks
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Channel $backlinks
     */
    public function removeBacklink(\Acceseo\MoonmetricsBundle\Entity\Channel $backlinks)
    {
        $this->backlinks->removeElement($backlinks);
    }

    /**
     * Get backlinks
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getBacklinks()
    {
        return $this->backlinks;
    }
}
