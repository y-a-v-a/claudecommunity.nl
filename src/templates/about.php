<?php

declare(strict_types=1);

use App\Ascii\Motif;
use App\Model\Ambassador;
use App\Model\Meetup;

/**
 * @var array{meetups: int, cities: int, ambassadors: int, since: ?DateTimeImmutable} $stats
 * @var array<string, int> $cities
 * @var list<Ambassador> $ambassadors
 * @var list<Meetup> $upcoming
 */

$next = $upcoming[0] ?? null;

?>
<?= partial('page-head', [
    'word' => 'ABOUT',
    'title' => 'About the Dutch Claude Community',
    'lead' => 'A community of people in the Netherlands who are curious about Claude and like to compare notes in person: '
        . 'what works, what does not, and what is just plain weird.',
]) ?>

<div class="wrap about">
  <div class="prose">
    <section aria-labelledby="what">
      <h2 id="what">What this is</h2>
      <p>
<?php if ($stats['since'] !== null): ?>
        It started in <?= e($stats['since']->format('F Y')) ?> with a single Claude Code meetup in Amsterdam.
<?php endif; ?>
        Since then the evenings have turned into a recurring spot for developers, founders, product people,
        operators and the simply curious, and the community has travelled to
        <?= e(plural($stats['cities'], 'city', 'cities')) ?> for <?= e(plural($stats['meetups'], 'meetup')) ?> in total.
      </p>
      <p>
        This website keeps the record: every meetup that has taken place, what is coming up next,
        and the ambassadors who make it happen.
      </p>
    </section>

    <section aria-labelledby="evening">
      <h2 id="evening">What happens at a meetup</h2>
      <p>
        Most editions follow the same simple recipe. A handful of short talks and live demos by
        community members, room for questions after each one, and plenty of time to keep talking
        over drinks afterwards.
      </p>
      <ul>
        <li>Meetups are free to attend, and in person only.</li>
        <li>The main language is English.</li>
        <li>All experience levels are welcome. A technical background helps at some editions, curiosity is the only requirement.</li>
        <li>Seats are limited, so registration goes through Luma and is confirmed by the host.</li>
      </ul>
      <p>
        Some evenings are for people deep into Claude Code and agentic workflows, others are an
        introduction for teams and businesses that are just getting started. The description of each
        meetup says who it is for.
      </p>
    </section>

    <section aria-labelledby="who">
      <h2 id="who">Who is behind it</h2>
      <p>
        The meetups are organised by Claude Community Ambassadors: volunteers who host events for
        their local community, with support from Anthropic, the company that makes Claude.
        Hosts and venues change from edition to edition, and many meetups are put together with
        local companies and enthusiasts who offer a room, a stage and their own stories.
      </p>
      <p>
        <a href="/ambassadors">Meet the ambassadors <span aria-hidden="true">→</span></a>
      </p>
    </section>

    <section aria-labelledby="join-in">
      <h2 id="join-in">How to join in</h2>
      <dl class="steps">
        <div>
          <dt>Come along</dt>
          <dd>
            Pick a meetup from <a href="/meetups">the list</a> and register on its Luma page.
<?php if ($next !== null): ?>
            The next one is <a href="<?= e($next->url()) ?>"><?= e($next->title) ?></a> in <?= e($next->city) ?>
            on <?= e($next->startsAt->format('j F')) ?>.
<?php endif; ?>
          </dd>
        </div>
        <div>
          <dt>Give a talk</dt>
          <dd>
            Built something with Claude, changed how your team works, or learned a lesson the hard way?
            Ten minutes is plenty. Use "Contact the Host" on a Luma event page, or message one of the
            ambassadors on LinkedIn.
          </dd>
        </div>
        <div>
          <dt>Host an evening</dt>
          <dd>
            A room, a screen and some chairs is all it takes. Ambassadors are always looking for venues,
            especially in cities the community has not visited yet.
          </dd>
        </div>
        <div>
          <dt>List your meetups</dt>
          <dd>
            Are you an ambassador elsewhere in the Netherlands? This site is meant to be shared.
            Get in touch and your meetups can be added.
          </dd>
        </div>
      </dl>
    </section>

    <section aria-labelledby="site">
      <h2 id="site">About this website</h2>
      <p>
        claudecommunity.nl is an independent community website, maintained by the ambassadors
        themselves. It is not an official Anthropic website. The site sets no cookies, runs no
        tracking and loads nothing from other parties.
      </p>
      <p>
        The titles and the tulips are cross-stitched, one x at a time, the way letters and
        flowers are embroidered on a traditional Dutch sampler. The row of canal houses at the
        bottom of each page is typed with an ordinary keyboard.
      </p>
    </section>
  </div>

  <aside class="about__aside">
    <div class="panel">
      <p class="panel__title">in numbers</p>
      <dl class="facts facts--stacked">
        <div><dt>meetups</dt><dd><?= e((string) $stats['meetups']) ?></dd></div>
        <div><dt>ambassadors</dt><dd><?= e((string) $stats['ambassadors']) ?></dd></div>
<?php if ($stats['since'] !== null): ?>
        <div><dt>since</dt><dd><?= e($stats['since']->format('F Y')) ?></dd></div>
<?php endif; ?>
      </dl>
    </div>

<?php if ($cities !== []): ?>
    <div class="panel">
      <p class="panel__title">cities visited</p>
      <ul class="tally">
<?php foreach ($cities as $name => $count): ?>
        <li>
          <a href="/meetups?city=<?= e(slugify($name)) ?>"><?= e($name) ?></a>
          <span class="tally__bar" aria-hidden="true"><?= str_repeat('█', $count) ?></span>
          <span class="tally__count"><?= e((string) $count) ?><span class="visually-hidden"> <?= $count === 1 ? 'meetup' : 'meetups' ?></span></span>
        </li>
<?php endforeach; ?>
      </ul>
    </div>
<?php endif; ?>

    <div class="about__motif" aria-hidden="true">
      <?= Motif::svg('tulip') ?>
      <?= Motif::svg('mill') ?>
      <?= Motif::svg('tulip') ?>
    </div>
  </aside>
</div>
