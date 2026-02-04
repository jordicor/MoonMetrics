<?php

namespace Acceseo\MoonmetricsBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Video
 *
 * @ORM\Table()
 * @ORM\Entity
 * @ORM\HasLifecycleCallbacks
 */
class Video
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
     * @ORM\Column(type="text", nullable=true)
     */
    protected $description;
    
    /**
     * @ORM\Column(type="string", nullable=true, length=25)
     */
    protected $duration;
    /**
     * @ORM\Column(type="string", nullable=true, length=25)
     */
    protected $definition;

    /**
     *@ORM\Column(type="string", nullable=true, length=512)
     */
    protected $thumbnail;

    /**
     * @ORM\ManyToOne(targetEntity="Platform", inversedBy="videos")
     */
    protected $platform;

    /**
     * @ORM\ManyToOne(targetEntity="Channel", inversedBy="videos")
     */
    protected $channel;

    /**
    * @var VideoStatistics
    *
    * @ORM\OneToMany(targetEntity="VideoStatistics", mappedBy="video")
    */
    private $video_statistics;

    /**
     * @ORM\Column(type="string", nullable=false, length=100, unique = true)
     * @ASSERT\NotBlank
     */
    protected $platform_video_id;

    /**
     * @ORM\Column(type="datetime")
     */
    protected $published_at;

    /**
     * @ORM\Column(type="datetime")
     */
    protected $last_scrapped;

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
     * Constructor
     */
    public function __construct()
    {
        $this->video_statistics = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Set created_at
     *
     * @param \DateTime $createdAt
     * @return Video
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
     * @return Video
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
     * @return Video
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
    public function getTitleLength()
    {
        return count($this->getTitle());
    }
    /**
    * Get video url
    *
    * @return string
    */
    public function getVideoUrl()
    {
        $platform_video_id = $this->getPlatformVideoId();
        $base = $this->getPlatform()->getVideoBaseUrl();
        return $base.$platform_video_id;
    }
    /**
     * Set description
     *
     * @param string $description
     * @return Video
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
    public function getDescriptionLength()
    {
        return count($this->getTitle());
    }
    /**
     * Set thumbnail
     *
     * @param string $thumbnail
     * @return Video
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

    /**
     * Set platform_video_id
     *
     * @param string $platformVideoId
     * @return Video
     */
    public function setPlatformVideoId($platformVideoId)
    {
        $this->platform_video_id = $platformVideoId;

        return $this;
    }

    /**
     * Get platform_video_id
     *
     * @return string 
     */
    public function getPlatformVideoId()
    {
        return $this->platform_video_id;
    }

    /**
     * Set published_at
     *
     * @param \DateTime $publishedAt
     * @return Video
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
     * @return Video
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
     * Set platform
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Platform $platform
     * @return Video
     */
    public function setPlatform(\Acceseo\MoonmetricsBundle\Entity\Platform $platform = null)
    {
        $this->platform = $platform;

        return $this;
    }

    /**
     * Get platform
     *
     * @return \Acceseo\MoonmetricsBundle\Entity\Platform 
     */
    public function getPlatform()
    {
        return $this->platform;
    }

    /**
     * Add video_statistics
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\VideoStatistics $videoStatistics
     * @return Video
     */
    public function addVideoStatistic(\Acceseo\MoonmetricsBundle\Entity\VideoStatistics $videoStatistics)
    {
        $this->video_statistics[] = $videoStatistics;

        return $this;
    }

    /**
     * Remove video_statistics
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\VideoStatistics $videoStatistics
     */
    public function removeVideoStatistic(\Acceseo\MoonmetricsBundle\Entity\VideoStatistics $videoStatistics)
    {
        $this->video_statistics->removeElement($videoStatistics);
    }

    /**
     * Get video_statistics
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getVideoStatistics()
    {
        return $this->video_statistics;
    }

    /**
     * Set duration
     *
     * @param string $duration
     * @return Video
     */
    public function setDuration($duration)
    {
        $this->duration = $duration;

        return $this;
    }

    /**
     * Get duration
     *
     * @return string 
     */
    public function getDuration()
    {
        return $this->duration;
    }

    /**
     * Set definition
     *
     * @param string $definition
     * @return Video
     */
    public function setDefinition($definition)
    {
        $this->definition = $definition;

        return $this;
    }

    /**
     * Get definition
     *
     * @return string 
     */
    public function getDefinition()
    {
        return $this->definition;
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
    public function getContentDetailsArray()
    {
        $contentDetails = array(
                    'duration' => $this->getDuration(),
                    'definition' => $this->getDefinition(),
                );
        return $contentDetails;
      }    

    /**
     * Set channel
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Channel $channel
     * @return Video
     */
    public function setChannel(\Acceseo\MoonmetricsBundle\Entity\Channel $channel = null)
    {
        $this->channel = $channel;

        return $this;
    }

    /**
     * Get channel
     *
     * @return \Acceseo\MoonmetricsBundle\Entity\Channel 
     */
    public function getChannel()
    {
        return $this->channel;
    }
    /**
     * Get latest video_statistics
     *
     * @return \Acceseo\MoonmetricsBundle\Entity\VideoStatistics
     */
    public function getLatestVideoStatistics()
    {
        if(count($this->video_statistics) > 0){
            return $this->video_statistics->get(count($this->video_statistics)-1);
        } else {
            return null;
        }
    }

}
