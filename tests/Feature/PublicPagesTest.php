<?php

use App\Models\BlogPost;
use App\Models\CommitteeMember;
use App\Models\Fixture;

beforeEach(function () {
    $this->withoutVite();
});

test('the blog lists posts and shows a post by slug', function () {
    $post = BlogPost::factory()->create(['title' => 'Club news', 'content' => 'Latest updates']);

    $this->get(route('blog.index'))->assertOk()->assertSee('Club news')->assertSee('Latest updates');
    $this->get(route('blog.show', $post->slug))->assertOk()->assertSee('Club news')->assertSee('Latest updates');
});

test('the committee page only shows active members in order', function () {
    CommitteeMember::factory()->create(['name' => 'Second', 'is_active' => true, 'sort_order' => 2]);
    CommitteeMember::factory()->create(['name' => 'First', 'is_active' => true, 'sort_order' => 1]);
    CommitteeMember::factory()->create(['name' => 'Inactive', 'is_active' => false]);

    $this->get(route('committee'))->assertOk()->assertSeeInOrder(['First', 'Second'])->assertDontSee('Inactive');
});

test('external links are shared with the page', function () {
    config(['external_links.links' => [['name' => 'Club shop', 'href' => 'https://example.com']]]);

    $this->get(route('external-links'))->assertOk()->assertSee('Club shop')->assertSee('https://example.com');
});

test('fixtures are filtered by rugby type and shown individually', function () {
    $touchFixture = Fixture::factory()->create(['type' => 'touch', 'opposition' => 'Touch opponents']);
    $unionFixture = Fixture::factory()->create(['type' => 'union', 'opposition' => 'Union opponents']);

    $this->get(route('touch-rugby.fixtures.index'))->assertOk()->assertSee('Touch opponents')->assertDontSee('Union opponents');
    $this->get(route('touch-rugby.fixtures.show', $touchFixture))->assertOk()->assertSee('Touch opponents')->assertSee('Tapping off at');

    $this->get(route('rugby-union.fixtures.index'))->assertOk()->assertSee('Union opponents')->assertDontSee('Touch opponents');
    $this->get(route('rugby-union.fixtures.show', $unionFixture))->assertOk()->assertSee('Union opponents')->assertSee('Kicking off at');

    $this->get('/fixtures/invalid')->assertNotFound();
});

test('training pages are accessible', function () {
    $this->get(route('touch-rugby.training-sessions'))->assertOk();
    $this->get(route('rugby-union.training-sessions'))->assertOk();
});
