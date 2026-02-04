<?php

namespace Acceseo\MoonmetricsBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * ChannelStatistics
 *
 * @ORM\Table()
 * @ORM\Entity
 * @ORM\HasLifecycleCallbacks
 */
class ChannelStatistics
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
    protected $timestamp;

    /**
     * @ORM\ManyToOne(targetEntity="Channel", inversedBy="channel_statistics")
     */
    protected $channel;
    /**
    * @ORM\Column(type="bigint")
    */
    protected $comment_count;
    /**
    * @ORM\Column(type="bigint")
    */
    protected $hidden_subscriber_count;
    /**
    * @ORM\Column(type="bigint")
    */
    protected $subscriber_count;
    /**
    * @ORM\Column(type="integer")
    */
    protected $video_count;
    /**
    * @ORM\Column(type="bigint")
    */
    protected $view_count;

    /**
     * @ORM\PrePersist
     * @ORM\PreUpdate
     */
    public function updatedTimestamps()
    {
        $this->setTimestamp(new \DateTime(date('Y-m-d H:i:s')));
    }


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
     * Set timestamp
     *
     * @param \DateTime $timestamp
     * @return ChannelStatistics
     */
    public function setTimestamp($timestamp)
    {
        $this->timestamp = $timestamp;

        return $this;
    }

    /**
     * Get timestamp
     *
     * @return \DateTime 
     */
    public function getTimestamp()
    {
        return $this->timestamp;
    }

    /**
     * Set channel
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Channel $channel
     * @return ChannelStatistics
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
     * Set comment_count
     *
     * @param integer $commentCount
     * @return ChannelStatistics
     */
    public function setCommentCount($commentCount)
    {
        $this->comment_count = $commentCount;

        return $this;
    }

    /**
     * Get comment_count
     *
     * @return integer 
     */
    public function getCommentCount()
    {
        return $this->comment_count;
    }

    /**
     * Set hidden_subscriber_count
     *
     * @param integer $hiddenSubscriberCount
     * @return ChannelStatistics
     */
    public function setHiddenSubscriberCount($hiddenSubscriberCount)
    {
        $this->hidden_subscriber_count = $hiddenSubscriberCount;

        return $this;
    }

    /**
     * Get hidden_subscriber_count
     *
     * @return integer 
     */
    public function getHiddenSubscriberCount()
    {
        return $this->hidden_subscriber_count;
    }

    /**
     * Set subscriber_count
     *
     * @param integer $subscriberCount
     * @return ChannelStatistics
     */
    public function setSubscriberCount($subscriberCount)
    {
        $this->subscriber_count = $subscriberCount;

        return $this;
    }

    /**
     * Get subscriber_count
     *
     * @return integer 
     */
    public function getSubscriberCount()
    {
        return $this->subscriber_count;
    }

    /**
     * Set video_count
     *
     * @param integer $videoCount
     * @return ChannelStatistics
     */
    public function setVideoCount($videoCount)
    {
        $this->video_count = $videoCount;

        return $this;
    }

    /**
     * Get video_count
     *
     * @return integer 
     */
    public function getVideoCount()
    {
        return $this->video_count;
    }

    /**
     * Set view_count
     *
     * @param integer $viewCount
     * @return ChannelStatistics
     */
    public function setViewCount($viewCount)
    {
        $this->view_count = $viewCount;

        return $this;
    }

    /**
     * Get view_count
     *
     * @return integer 
     */
    public function getViewCount()
    {
    	return $this->view_count;
    }

    public function getStatisticsArray()
    {
        $statistics = array(
                    'commentCount' => $this->getCommentCount(),
                    'hiddenSubscriberCount' => $this->getHiddenSubscriberCount(),
                    'subscriberCount' => $this->getSubscriberCount(),
                    'videoCount' => $this->getVideoCount(),
                    'viewCount' =>  $this->getViewCount()
                );
        return $statistics;
    }
}
