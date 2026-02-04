/** author: Christian Córdoba Andrés */

(function( $ ) {

	$.fn.humanify = function(options) {
		var opts = $.extend({}, $.fn.humanify.defaults, options);  
		opts.locale = opts.langs[opts.locale] ? opts.locale : 'en';

		var selected = (opts.selector ? $(opts.selector) : undefined);

		if(selected){
			selected.each(function(){  
				$(this).text($.fn.humanify.execute(opts));
			});
		}else {
			return $.fn.humanify.execute(opts);
		}

	};

	$.fn.humanify.generateString = function(human_time, opts){
		var lang = opts.langs[opts.locale];
		var string = '';
		if((new String(human_time['d'])).replace("~ ", "") > 0){
			string += human_time['d'] + ' ' +((new String(human_time['d'])).replace("~ ", "")== 1 ? lang.day : lang.days) + ' ';
		}
		if((new String(human_time['h'])).replace("~ ", "") > 0){
			string += human_time['h'] + ' ' +((new String(human_time['h'])).replace("~ ", "")== 1 ? lang.hour : lang.hours) + ' ';
		}
		if((new String(human_time['m'])).replace("~ ", "") > 0){
			string += human_time['m'] + ' ' +((new String(human_time['m'])).replace("~ ", "") == 1 ? lang.minute : lang.minutes) + ' ';
		}
		if((new String(human_time['s'])).replace("~ ", "") > 0){
			string += human_time['s'] + ' ' +((new String(human_time['s'])).replace("~ ", "")== 1 ? lang.second : lang.seconds) + ' ';
		}
		return string.trim();
	};

	$.fn.humanify.secondsToHuman = function(inputSeconds, opts){
		var secondsInAMinute = 60;
		var secondsInAnHour  = 60 * secondsInAMinute;
		var secondsInADay    = 24 * secondsInAnHour;

		var days = Math.floor(inputSeconds / secondsInADay);

		var hourSeconds = inputSeconds % secondsInADay;
		var hours = Math.floor(hourSeconds / secondsInAnHour);

		var minuteSeconds = hourSeconds % secondsInAnHour;
		var minutes = Math.floor(minuteSeconds / secondsInAMinute);
		
		var remainingSeconds = minuteSeconds % secondsInAMinute;
		var seconds = Math.ceil(remainingSeconds);

		var obj = {
		    'd' : days,
		    'h' : hours,
		    'm' : minutes,
		    's' : seconds,
		};

		return obj;
	};

	$.fn.humanify.execute = function(opts){
		var human_time = $.fn.humanify.secondsToHuman(opts.seconds);
		var rounded = (opts.round == 'true' ? $.fn.humanify.autoRound(human_time, opts) : $.fn.humanify.roundHumanTime(human_time, opts));
		var string = $.fn.humanify.generateString(rounded, opts);
		return string;
	};

	$.fn.humanify.roundHumanTime = function(human_time, opts){
		if(opts.round === 'false') return human_time;
		if(opts.round == 'days'){
			human_time['d'] = '~ '+human_time['d'];
			human_time['h'] = 0;
			human_time['m'] = 0;
			human_time['s'] = 0;
		} else if(opts.round == 'hours'){
			human_time['h'] =  '~ '+human_time['h'];
			human_time['m'] = 0;
			human_time['s'] = 0;
		} else if(opts.round == 'minutes'){
			human_time['m'] =  '~ '+human_time['m'];
			human_time['s'] = 0;
		}
		return human_time;
	};

	$.fn.humanify.autoRound = function(human_time, opts){
		if(human_time['d'] > 0){
			opts.round = 'days';
		} else if(human_time['h'] > 0){
			opts.round = 'hours';
		} else if(human_time['m'] > 0){
			opts.round = 'minutes';
		}
		return $.fn.humanify.roundHumanTime(human_time, opts);
	};

	$.fn.humanify.defaults = {  
		langs : {
			'es' : {
				'day' : 'día',
				'days' : 'días',
				'hour' : 'hora',
				'hours': 'horas',
				'minute' : 'minuto',
				'minutes' : 'minutos',
				'second' : 'segundo',
				'seconds' : 'segundos'
			},
			'en' : {
				'day' : 'day',
				'days' : 'days',
				'hour' : 'hour',
				'hours': 'hours',
				'minute' : 'minute',
				'minutes' : 'minutes',
				'second' : 'second',
				'seconds' : 'seconds'
			}
		},
		locale  : 'en',
		round : 'false',
		selector : undefined
	}; 
}( jQuery ));
// $().humanify({seconds:3000000, round: 'true'});