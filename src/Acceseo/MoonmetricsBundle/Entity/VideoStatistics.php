<?php

namespace Acceseo\MoonmetricsBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * VideoStatistics
 *
 * @ORM\Table()
 * @ORM\Entity
 * @ORM\HasLifecycleCallbacks
 */
class VideoStatistics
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
     * @ORM\ManyToOne(targetEntity="Video", inversedBy="video_statistics")
     */
    protected $video;
    /**
    * @ORM\Column(type="bigint")
    */
    protected $view_count;
    /**
    * @ORM\Column(type="bigint")
    */
    protected $like_count;
    /**
    * @ORM\Column(type="bigint")
    */
    protected $dislike_count;
    /**
    * @ORM\Column(type="bigint")
    */
    protected $favorite_count;
    /**
    * @ORM\Column(type="bigint")
    */
    protected $comment_count;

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


    public function getStatisticsArray()
    {
        $statistics = array(
            'viewCount' =>$this->getViewCount(),
            'likeCount' =>$this->getLikeCount(),
            'dislikeCount' =>$this->getDislikeCount(),
            'favoriteCount' =>$this->getFavoriteCount(),
            'commentCount' =>$this->getCommentCount(),
        );
        return $statistics;
    }

    /**
     * Set timestamp
     *
     * @param \DateTime $timestamp
     * @return VideoStatistics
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
     * Set view_count
     *
     * @param integer $viewCount
     * @return VideoStatistics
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

    /**
     * Set like_count
     *
     * @param integer $likeCount
     * @return VideoStatistics
     */
    public function setLikeCount($likeCount)
    {
        $this->like_count = $likeCount;

        return $this;
    }

    /**
     * Get like_count
     *
     * @return integer 
     */
    public function getLikeCount()
    {
        return $this->like_count;
    }

    /**
     * Set dislike_count
     *
     * @param integer $dislikeCount
     * @return VideoStatistics
     */
    public function setDislikeCount($dislikeCount)
    {
        $this->dislike_count = $dislikeCount;

        return $this;
    }

    /**
     * Get dislike_count
     *
     * @return integer 
     */
    public function getDislikeCount()
    {
        return $this->dislike_count;
    }

    /**
     * Set favorite_count
     *
     * @param integer $favoriteCount
     * @return VideoStatistics
     */
    public function setFavoriteCount($favoriteCount)
    {
        $this->favorite_count = $favoriteCount;

        return $this;
    }

    /**
     * Get favorite_count
     *
     * @return integer 
     */
    public function getFavoriteCount()
    {
        return $this->favorite_count;
    }

    /**
     * Set comment_count
     *
     * @param integer $commentCount
     * @return VideoStatistics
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
     * Set video
     *
     * @param \Acceseo\MoonmetricsBundle\Entity\Video $video
     * @return VideoStatistics
     */
    public function setVideo(\Acceseo\MoonmetricsBundle\Entity\Video $video = null)
    {
        $this->video = $video;

        return $this;
    }

    /**
     * Get video
     *
     * @return \Acceseo\MoonmetricsBundle\Entity\Video 
     */
    public function getVideo()
    {
        return $this->video;
    }
}
