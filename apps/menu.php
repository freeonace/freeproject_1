<?php
return [
	'sections'	=> [
		'home'			=> ['label' => 'Home', 'name' => 'Network', 'brand' => 'Net', 'icon' => 'home', 'group' => 'home'],

		'nations'		=> ['label' => 'Nations', 'name' => 'Nations', 'brand' => 'Nat', 'icon' => 'flag_circle', 'group' => 'nations', 'comp' => 5],

		'continental'	=> ['label' => 'Continental', 'name' => 'Continental', 'brand' => 'Cnt', 'icon' => 'public', 'group' => 'competition', 'comp' => 1],

		'challenge'		=> ['label' => 'Challenge', 'name' => 'Challenge', 'brand' => 'Chl', 'icon' => 'globe', 'group' => 'competition', 'comp' => 2],

		'champions'		=> ['label' => 'Champions', 'name' => 'Champions', 'brand' => 'Chm', 'icon' => 'stars', 'group' => 'champions', 'comp' => 3],

		// Users
		'account'		=> ['label' => 'ACCOUNT', 'name' => 'Account', 'icon' => 'fa-user', 'group' => 'account', 'hidden' => true],
		'admin'			=> ['label' => 'ADMIN', 'name' => 'Admin', 'icon' => 'fa-user-shield', 'group' => 'admin', 'hidden' => true],

	],
	'groups' => [
		'home'		=> [
			'associations' => 'Associations', 'teams' => 'Teams', 'leagues' => 'Leagues', 'fixtures' => 'Fixtures', 'players' => 'Players', 'news' => 'News',
		],

		'nations'	=> [
			'matches' => 'Matches', 'standings' => 'Standings', 'team-stats' => 'Team & Stats', 'news' => 'News',
		],

		'competition'	=> [
			'matches' => 'Matches', 'standings' => 'Standings', 'team-stats' => 'Team & Stats', 'history' => 'History', 'news' => 'News',
		],

		'champions'		=> ['matches' => 'Matches', 'history' => 'History', 'news' => 'News',],

		// Users
		'account'	=> ['signin' => 'Sign In', 'signup' => 'Sign Up', 'signout' => 'Sign Out', 'icon' => 'Change Icon'],
		'admin'		=> [],
	],
	
	'args' => [
		'home/teams'			=> 3,
		'home/leagues'			=> 3,
	],
];