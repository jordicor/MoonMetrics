--[[
@author: Christian Córdoba Andrés -- Acceseo

LPops N items from a list
]]--
local q = KEYS[1]
local n = KEYS[2]
local r = {}

for i = 1, n do  -- The range includes both ends.
  r[i] = redis.call('lpop', q)
end

return r