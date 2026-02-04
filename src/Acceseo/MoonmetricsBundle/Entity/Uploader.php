<?php

namespace Acceseo\MoonmetricsBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Uploader
 *
 * @ORM\Table()
 * @ORM\Entity
 * @ORM\HasLifecycleCallbacks
 */
class Uploader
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
     * @ORM\Column(type="string", nullable=false, length=255, unique = true)
     * @ASSERT\NotBlank
     */
    protected $canonical_username;

    /**
     * @ORM\ManyToOne(targetEntity="Platform", inversedBy="uploaders")
     */
    protected $platform;

    /**
     * @ORM\Column(type="string", nullable=false, length=100, unique = true)
     * @ASSERT\NotBlank
     */
    protected $platform_uploader_id;


    /**
    * @var Channel
    *
    * @ORM\OneToMany(targetEntity="Channel", mappedBy="uploader")
    */
    protected $channels;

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
     * @return Uploader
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
     * @return Uploader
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
     * Set canonical_username
     *
     * @param string $canonicalUsername
     * @return Uploader
     */
    public function setCanonicalUsername($canonicalUsername)
    {
        $this->canonical_username = $canonicalUsername;

        return $this;
    }

    /**
     * Get canonical_username
     *
     * @return string 
     */
    public function getCanonicalUsername()
    {
        return $this->canonical_username;
    }

    /**
     * Set platform_uploader_id
     *
     * @param string $platformUploaderId
     * @return Uploader
     */
    public function setPlatformUploaderId($platformUploaderId)
    {
        $this->platform_uploader_id = $platformUploaderId;

        return $this;
    }

    /**
     * Get platform_uploader_id
     *
     * @return string 
     */
    public function getPlatformUploaderId()
    {
        return $this->platform_uploader_id;
    }

    /**
     * Set platform
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Platform $platform
     * @return Uploader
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
     * @return Uploader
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
}
