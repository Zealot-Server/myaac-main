<?php
/** SEO metadata for public Zealot pages. */
function zealotSeoMetadata($page, array $query = [])
{
  $pages = [
    'news' => [
      'Zealot Server | Free MMORPG & PvP Online Game',
      'Play Zealot, an online MMORPG in public alpha. Start in Rookgaard, explore the world, train your skills and join PvP battles.',
    ],
    'downloadclient' => [
      'Download Zealot Client for Windows, macOS and Linux',
      'Download the free Zealot game client for Windows, macOS or Linux and start your MMORPG adventure.',
    ],
    'serverinfo' => [
      'Zealot Server Info | MMORPG Rates and Game Settings',
      'Discover Zealot server information, game settings, experience stages and how to connect to the online world.',
    ],
    'expstages' => [
      'Zealot Experience Stages | MMORPG Progression',
      'See the experience stages and progression rates available on the Zealot MMORPG server.',
    ],
    'highscores' => [
      'Zealot Highscores | MMORPG Rankings',
      'Explore the Zealot player rankings and compare experience, levels and skills.',
    ],
    'online' => [
      'Players Online | Zealot MMORPG',
      'See which characters are currently online in the Zealot game world.',
    ],
    'rules' => [
      'Zealot Server Rules | Fair Play',
      'Read the Zealot server rules and learn how to play fairly with the community.',
    ],
    'newsarchive' => [
      'Zealot News Archive | MMORPG Updates',
      'Read the latest Zealot server announcements, client updates and game news.',
    ],
    'guilds' => [
      'Zealot Guilds | MMORPG Community',
      'Discover guilds and meet the community in the Zealot online game world.',
    ],
    'characters' => [
      'Zealot Characters | MMORPG Community',
      'Find characters and explore player profiles in the Zealot MMORPG.',
    ],
    'creatures' => [
      'Zealot Creatures | MMORPG Bestiary',
      'Explore creatures and monsters in the Zealot MMORPG bestiary.',
    ],
    'spells' => [
      'Zealot Spells | MMORPG Guide',
      'Browse spells and abilities for your Zealot MMORPG character.',
    ],
    'faq' => [
      'Zealot FAQ | Getting Started',
      'Find answers to common questions about starting and playing Zealot.',
    ],
  ];
  $page = strtolower((string) $page);
  if ($page === '') {
    $page = 'news';
  }
  $public = isset($pages[$page]);
  $base = 'https://www.zealot.website/';
  $url = $page === 'news' ? $base : $base . '?subtopic=' . rawurlencode($page);
  $defaults = ['Zealot Server', 'Explore Zealot, an online MMORPG in public alpha.'];
  $info = $pages[$page] ?? $defaults;
  // Filtered search results and account actions must not be indexed as duplicate
  // landing pages. In particular, never reflect tokens or personal data in URLs.
  $extra = array_diff(array_keys($query), ['subtopic', 'p']);
  $route = $query['subtopic'] ?? ($query['p'] ?? null);
  $validRoute =
    (!isset($query['subtopic']) || !isset($query['p'])) &&
    ($route === null || (is_string($route) && strtolower($route) === $page));
  // MyAAC also uses legacy links such as ?downloadclient and ?news.
  // Accept only an exact bare route; never copy arbitrary query parameters.
  if (
    $route === null &&
    count($query) === 1 &&
    array_key_exists($page, $query) &&
    $query[$page] === ''
  ) {
    $extra = [];
  }
  $indexable = $public && count($extra) === 0 && $validRoute;
  return [
    'page' => $page,
    'title' => $info[0],
    'description' => $info[1],
    'url' => $url,
    'indexable' => $indexable,
    'public' => $public,
  ];
}
