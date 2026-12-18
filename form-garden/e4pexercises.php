<?php
	$entityName = '\'The Serene Entity\'';

	$exercises = [
		[
			"name" => "saying hello",
			"chapter" => 2,
			"number" => 1,
			"wide" => false,
			"icon" => "@waving_hand",
			"description" => "Tahir's consciousness has been uploaded to peprojects.dev and now lives through {$entityName}. Please let us know who you are by entering your name."
		],
		[
			"name" => "counting characters",
			"chapter" => 2,
			"number" => 2,
			"wide" => false,
			"icon" => "<span class='text-icon'>abc=3</span>",
			"description" => "{$entityName} is learning to process text input. Running exercise 2... Please enter text below to recieve the its length in characters."
		],
		[
			"name" => "printing quotes",
			"chapter" => 2,
			"number" => 3,
			"wide" => false,
			"icon" => "<svg viewBox='0 0 24 24' > <!--Boxicons v4.0.0 https://boxicons.com | License  https://docs.boxicons.com/free--><path d='M12 2C6.49 2 2 6.49 2 12c0 2.14.69 4.22 1.96 5.93l-1.77 2.48A.997.997 0 0 0 3 21.99h9c5.51 0 10-4.49 10-10S17.51 2 12 2m0 18H4.94l1.08-1.52c.27-.38.24-.89-.06-1.24A8 8 0 0 1 3.99 12c0-4.41 3.59-8 8-8s8 3.59 8 8-3.59 8-8 8Z'/><path d='M14.75 9c-1.24 0-2.25 1.01-2.25 2.25s1.01 2.25 2.25 2.25c-.32.35-.73.6-1.25.7v.76c1.97-.22 3.5-1.67 3.5-3.71C17 10.01 15.99 9 14.75 9'/><path d='M9.25 9C8.01 9 7 10.01 7 11.25s1.01 2.25 2.25 2.25c-.32.35-.73.6-1.25.7v.76c1.97-.22 3.5-1.67 3.5-3.71C11.5 10.01 10.49 9 9.25 9'/></svg>",
			"description" => "{$entityName} is curious about the various quotes that have been spoken throughout time. Please provide it with a quote and an author for credit."
		],
		[
			"name" => "madlib",
			"chapter" => 2,
			"number" => 4,
			"wide" => true,
			"icon" => "<span class='text-icon' style='border-top: 1px solid currentColor;'>noun</span>",
			"description" => "{$entityName} has provided 4, [GENERATING ADJECTIVE...] silly story templates. Please help it fill in the blanks."
		],
		[
			"name" => "simple math",
			"chapter" => 2,
			"number" => 5,
			"wide" => false,
			"icon" => "<svg viewBox='0 0 24 24' ><!--Boxicons v4.0.0 https://boxicons.com | License  https://docs.boxicons.com/free--><path d='M7 12h2v2H7z'></path><path d='M7 16h2v2H7z'></path><path d='M11 12h2v2h-2z'></path><path d='M7 6h10v4H7z'></path><path d='M11 16h2v2h-2z'></path><path d='M15 12h2v6h-2z'></path><path d='M19 2H5c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2ZM5 20V4h14v16z'></path></svg>",
			"description" => "{$entityName} is a pro at simple math (unless you want to divide by 0). Test its skills by providing two numbers."
		],
		[
			"name" => "retirement calculator",
			"chapter" => 2,
			"number" => 6,
			"wide" => false,
			"icon" => "@elderly",
			"description" => "{$entityName} would like to know your current age and the age you would like to retire. It will determine the year you retire."
		],	
		[
			"name" => "simple interest",
			"chapter" => 3,
			"number" => 12,
			"wide" => false,
			"icon" => "@percent",
			"description" => "We know you likely already have an app to calculate longterm investments. Let's help {$entityName} learn some simple interest math by testing some values."
		],	
		[
			"name" => "numbers to names",
			"chapter" => 4,
			"number" => 21,
			"wide" => false,
			"icon" => "@calendar_month",
			"description" => "Running exercise 21... Please enter a number from 1 to 12 to receive its corresponding month."
		],
		[
			"name" => "anagram checker",
			"chapter" => 5,
			"number" => 24,
			"wide" => false,
			"icon" => "<span class='text-icon'>hi=ih</span>",
			"description" => "{$entityName} understands that anagrams are words built from the exact letters. Please enter two words to ensure its understanding. <em>All unicode characters allowed</em>."
		],
		[
			"name" => "validating inputs",
			"chapter" => 5,
			"number" => 27,
			"wide" => true,
			"icon" => "@check_circle",
			"description" => "{$entityName} is learning to validate inputs. Tahir tried to provide some data to start but can't seem to remember everything. Please provide some sample information."
		],
		[
			"name" => "multiplication table",
			"chapter" => 6,
			"number" => 30,
			"wide" => false,
			"icon" => "@speed_2x",
			"description" => "{$entityName} can calculate products, well, up to 149... Please select a base number to generate a multiplication table."
		],	
		[
			"name" => "magic 8 ball",
			"chapter" => 7,
			"number" => 33,
			"wide" => false,
			"icon" => "@counter_8",
			"description" => "Ask {$entityName} any question. Be bewildered by its omniscence."
		],
		[
			"name" => "filter strings",
			"chapter" => 7,
			"number" => 38,
			"wide" => true,
			"icon" => "@filter_alt",
			"description" => "{$entityName} is learning the essential tool of the filter. Tahir still remembers his favorite movies and has filled the textarea with them. Please enter your own strings, <em>separated by spaces</em>. Then, apply 1 or more filters."
		],
		[
			"name" => "team search",
			"chapter" => 8,
			"number" => 44,
			"wide" => false,
			"icon" => "@search",
			"description" => "{$entityName} is learning the essential tool of the search. Currently, there are 30 NBA teams. Please test the search functionality by entering a team name. <em>City names and nicknames should not be included in queries</em>."
		],	
		[
			"name" => "word finder",
			"chapter" => 8,
			"number" => 45,
			"wide" => true,
			"icon" => "@find_replace",
			"description" => "{$entityName} is learning to find and replace human made errors. Please test the functionality by writing some text and groups of text you would like replaced."
		]
	];
?>