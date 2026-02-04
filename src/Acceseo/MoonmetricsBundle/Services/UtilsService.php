<?php
namespace Acceseo\MoonmetricsBundle\Services;

require_once __DIR__."/../Lib/Text-Statistics/TextStatistics.php";
require_once __DIR__."/../Lib/Text_LanguageDetect-0.3.0/Text/LanguageDetect.php";


use DaveChild\TextStatistics;

class UtilsService
{
	public function strToCanonical($str)
	{
		return strtolower($str);
	}
	/** 
	 * Convert number of seconds into hours, minutes and seconds 
	 * and return an array containing those values 
	 * 
	 * @param integer $inputSeconds Number of seconds to parse 
	 * @return array 
	 */ 
	public function secondsToHuman($seconds)
	{

		$secondsInAMinute = 60;
		$secondsInAnHour  = 60 * $secondsInAMinute;
		$secondsInADay    = 24 * $secondsInAnHour;

		$days = floor($inputSeconds / $secondsInADay);

		$hourSeconds = $inputSeconds % $secondsInADay;
		$hours = floor($hourSeconds / $secondsInAnHour);

		$minuteSeconds = $hourSeconds % $secondsInAnHour;
		$minutes = floor($minuteSeconds / $secondsInAMinute);
		
		$remainingSeconds = $minuteSeconds % $secondsInAMinute;
		$seconds = ceil($remainingSeconds);

		$obj = array(
		    'd' => (int) $days,
		    'h' => (int) $hours,
		    'm' => (int) $minutes,
		    's' => (int) $seconds,
		);

		return $obj;
	}
	
	/**
	* Original Author: SEO Review Tools
	* website: http://www.seoreviewtools.com
	* 
	* Script Name: Keyword density checker 
	* Version: 1.0
	* Updates: http://www.seoreviewtools.com/multi-keyword-density-checker-php-script/
	* Modified to fit Moonmetrics features.
	*/
	public function keywordDenstiy($text)
	{
		$stopWords = array(" a ", " able ", " about ", " above ", " abroad ", " accordance ", " according ", " accordingly ", " across ", " actually ", " added ", " after ", " afterwards ", " again ", " against ", " ago ", " ah ", " ahead ", " ain't ", " almost ", " along ", " alongside ", " already ", " also ", " although ", " always ", " am ", " amid ", " amidst ", " among ", " amongst ", " an ", " and ", " another ", " any ", " anybody ", " anyhow ", " anymore ", " anyone ", " anything ", " anyway ", " anyways ", " anywhere ", " apart ", " apparently ", " approximately ", " are ", " aren't ", " around ", " as ", " aside ", " at ", " awfully ", " be ", " became ", " because ", " become ", " becomes ", " becoming ", " been ", " before ", " beforehand ", " began ", " begin ", " begins ", " behind ", " being ", " beings ", " besides ", " between ", " beyond ", " both ", " briefly ", " but ", " by ", " came ", " can ", " cannot ", " can't ", " certainly ", " clearly ", " come ", " comes ", " concerning ", " consequently ", " corresponding ", " could ", " couldn't ", " currently ", " definitely ", " despite ", " did ", " didn't ", " directly ", " do ", " does ", " doesn't ", " doing ", " done ", " don't ", " due ", " during ", " each ", " either ", " else ", " elsewhere ", " ends ", " enough ", " entirely ", " especially ", " etc. ", " even ", " evenly ", " ever ", " evermore ", " every ", " everybody ", " everyone ", " everything ", " everywhere ", " exactly ", " except ", " fairly ", " far ", " farther ", " fewer ", " finds ", " for ", " forever ", " from ", " fully ", " further ", " furthered ", " furthering ", " furthermore ", " furthers ", " generally ", " get ", " gets ", " getting ", " goes ", " going ", " gone ", " got ", " gotten ", " greetings ", " had ", " hadn't ", " happens ", " hardly ", " has ", " hasn't ", " have ", " haven't ", " having ", " he ", " he'd ", " he'll ", " hello ", " hence ", " her ", " here ", " hereafter ", " hereby ", " herein ", " here's ", " hereupon ", " hers ", " herself ", " he's ", " hi ", " him ", " himself ", " his ", " hither ", " hopefully ", " however ", " how's ", " i ", " i'd ", " if ", " i'll ", " i'm ", " immediately ", " importance ", " in ", " inasmuch ", " inc. ", " indeed ", " insofar ", " instead ", " into ", " inward ", " is ", " isn't ", " it ", " it'll ", " its ", " it's ", " itself ", " i've ", " just ", " keep ", " keeps ", " kept ", " known ", " largely ", " lately ", " later ", " less ", " lest ", " let ", " let's ", " likely ", " likewise ", " looking ", " looks ", " mainly ", " many ", " may ", " maybe ", " me ", " mean ", " means ", " meantime ", " meanwhile ", " merely ", " might ", " mine ", " minus ", " more ", " moreover ", " mostly ", " much ", " must ", " mustn't ", " my ", " myself ", " namely ", " nay ", " nearly ", " necessarily ", " neither ", " nevertheless ", " nobody ", " nonetheless ", " noone ", " no-one ", " nor ", " normally ", " not ", " nothing ", " notwithstanding ", " nowhere ", " obviously ", " of ", " often ", " oh ", " ok ", " okay ", " on ", " one's ", " only ", " onto ", " or ", " other ", " others ", " otherwise ", " ought ", " our ", " ours ", " ourselves ", " over ", " overall ", " particularly ", " per ", " perhaps ", " please ", " plus ", " poorly ", " possibly ", " potentially ", " predominantly ", " presumably ", " previously ", " primarily ", " probably ", " promptly ", " quite ", " rather ", " readily ", " really ", " reasonably ", " regarding ", " regardless ", " regards ", " relatively ", " respectively ", " secondly ", " seem ", " seemed ", " seeming ", " seems ", " self ", " selves ", " seriously ", " shall ", " she ", " she'd ", " she'll ", " she's ", " should ", " shouldn't ", " sides ", " significantly ", " similarly ", " since ", " slightly ", " so ", " some ", " somebody ", " someday ", " somehow ", " someone ", " something ", " sometime ", " sometimes ", " somewhat ", " somewhere ", " specifically ", " still ", " stop ", " strongly ", " substantially ", " successfully ", " such ", " sufficiently ", " suggest ", " sure ", " tends ", " than ", " thank ", " thanks ", " that ", " that'll ", " that's ", " the ", " their ", " theirs ", " them ", " themselves ", " then ", " thence ", " there ", " thereafter ", " thereby ", " therefore ", " therein ", " there'll ", " thereof ", " there's ", " thereto ", " thereupon ", " these ", " they ", " they'd ", " they'll ", " they're ", " they've ", " this ", " thoroughly ", " those ", " though ", " through ", " throughout ", " thus ", " to ", " too ", " truly ", " under ", " underneath ", " undoing ", " unfortunately ", " unless ", " unlike ", " unlikely ", " until ", " unto ", " upon ", " us ", " usefully ", " usefulness ", " uses ", " using ", " usually ", " various ", " versus ", " very ", " via ", " viz ", " vs. ", " was ", " wasn't ", " way ", " ways ", " we ", " we'd ", " welcome ", " we'll ", " went ", " were ", " we're ", " weren't ", " we've ", " whatever ", " what'll ", " what's ", " whence ", " whenever ", " whereafter ", " whereas ", " whereby ", " wherein ", " where's ", " whereupon ", " wherever ", " whether ", " whichever ", " while ", " whilst ", " whither ", " who'd ", " whoever ", " who'll ", " whom ", " whomever ", " who's ", " whose ", " why ", " widely ", " willing ", " with ", " within ", " without ", " wonder ", " won't ", " would ", " wouldn't ", " yes ", " yet ", " you ", " you'd ", " you'll ", " your ", " you're ", " yours ", " yourself ", " yourselves ", " you've ", " http ", " goo ", " gl ");
		// Remove filter words form input and count the number of removed words
		$textFiltered = str_replace($stopWords, ' ',  $text, $replaceCount);
		
		// Count the number of words found within the filtered words string (input), returns an array
		$keywordsArray = str_word_count($textFiltered, 1);
		
		// Count the number of words found within the filtered words string (input), returns a string
		$wordCount = str_word_count($textFiltered, 0);
		
		$keywordsSorted = ''; // 1 word match 
			
		for ($i = 0; $i < count($keywordsArray); $i++){
			// 1 word phrase match 
			if ($i < $wordCount){
				$keywordsSorted .= $keywordsArray[$i].',';			
			} 
		}
		
		// Build array form string. 
		$keywordsSorted = array_filter(explode(',', $keywordsSorted));			
		$keywordsSorted = array_count_values($keywordsSorted);
		asort($keywordsSorted);
		arsort($keywordsSorted);	
		
		foreach ($keywordsSorted as $key => $value){
			$keywordsSorted[$key] = array($value, number_format((100 / $wordCount * $value),2));		
		}
		return $keywordsSorted;
	}

	public function readabilityIndex($text)
	{
		if($text == null || strlen($text) < 1){
			return PHP_INT_MAX;
		}
		$textstatistics = new \DaveChild\TextStatistics\TextStatistics();
		return $textstatistics->gunning_fog_score($text);
	}

	public function languageDetection($text="")
	{
		if($text == null || strlen($text) < 1){
			return null;
		}
		$l = new \Text_LanguageDetect();

		try {
		    $result = $l->detect($text, 1);
		    return $result;
		} catch (\Text_LanguageDetect_Exception $e) {
		    return null;
		}
	}
}
