<?php
namespace Acceseo\MoonmetricsBundle\Services;

class RedisProxyService
{
	private $container;
	private $redis;
	private $lua_mlpop = 
<<<LUA
local q = KEYS[1]
local uq = "unique:" .. q
local n = KEYS[2]
local r = {}

for i = 1, n do
	r[i] = redis.call('lpop', q)
	local item = cjson.decode(r[i] or '[]')
	redis.call('srem', uq, item.id)
end

return r
LUA;
	private $lua_mrpush = 
<<<LUA
local q = KEYS[1]
local uq = "unique:" .. q
local items_str = KEYS[2]

local items = cjson.decode(items_str)
local inserted = 0

for i, item in ipairs(items) do
	local res = redis.call('sadd', uq, item.id)
	if tonumber(res) == 1 then 
		redis.call('rpush', q, cjson.encode(item))
		inserted = inserted + 1
	end
end

return inserted
LUA;

	public function __construct($container, $client) {
		$this->container = $container;
		$this->redis = $this->container->get('snc_redis.'.$client);
	}

	/**
	 * DEPRECATED pushes 1 item
	 * Use mrpush
	 * @param  string $q   [description]
	 * @param  [type] $msg [description]
	 * @return [type]      [description]
	 */
	public function rpush($q = 'default', $msg)
	{
		try {
			$json_msg = json_encode($msg);
			$this->redis->rpush($q, $json_msg);
			return true;
		} catch (Exception $e) {
			return false;
		}
	}
	/**
	 * DEPRECATED pops 1 item
	 * Use mlpop
	 * @param  string $q [description]
	 * @return [type]    [description]
	 */
	public function lpop($q = 'default')
	{
		try {
			$msg = $this->redis->lpop($q);
			if($msg != null){
				$msg = json_decode($msg);
				$msg = (array)$msg;
			}
			return $msg;
		} catch (Exception $e) {
			return null;
		}
	}
	/**
	 * Pops n elements from a redis list.
	 * Using eval + LUA loop is faster than predis pipe + php loop
	 * @param  string  $q           Queue
	 * @param  integer $items       Number of items
	 * @param  bool  $checked_pop   Uses set to check for duplicates in queues
	 * @return array                Messages
	 */
	public function mlpop($q = 'default', $items = 1, $checked_pop)
	{
		try {
			if($checked_pop === true){
				$msgs = $this->redis->eval($this->lua_mlpop, 2, $q, $items);
				foreach ($msgs as $key => $m) {
					$msgs[$key] = json_decode($m);
				}
			} else {
				$msgs = $this->redis->pipeline(function($pipe) use($q, $items){
					for ($i=0; $i < $items; $i++) { 
						$pipe->lpop($q);
					}
				});
				foreach ($msgs as $key => $m) {
					$msgs[$key] = json_decode($m);
				}
				$end = microtime(true);
			}
			return $msgs;
		} catch (Exception $e) {
			return null;
		}
	}
	public function mrpush($q = 'default', $msgs, $checked_push = true)
	{
		try {
			if($checked_push === true){
				$json_msg = json_encode($msgs);
				$r = $this->redis->eval($this->lua_mrpush, 2, $q, $json_msg);
			} else {
				$ret = $this->redis->pipeline(function($pipe) use($q, $msgs){
					foreach ($msgs as $key => $m) {
						$json_msg = json_encode($m);
						$pipe->rpush($q, $json_msg);	
					}
				});
				$r = true;
			}
			return $r;
		} catch (Exception $e) {
			return null;
		}
	}
	public function llen($q)
	{
		try {
			return $this->redis->llen($q);
		} catch (Exception $e) {
			return null;
		}
	}
	public function zadd($key, $score, $member)
	{
		try {
			return $this->redis->zadd($key, $score, $member);
		} catch (Exception $e) {
			return null;
		}
	}
	public function zrevrank($key, $member)
	{
		try {
			return $this->redis->zrevrank($key, $member);
		} catch (Exception $e) {
			return null;
		}
	}
	public function zrevrange($key, $start, $stop)
	{
		try {
			return $this->redis->zrevrange($key, $start, $stop);
		} catch (Exception $e) {
			return null;
		}
	}
}

