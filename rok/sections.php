<?php
function profile($full) {
    $heading = $full ? 'h1' : 'h2';
    $roles = [
        ['SpaGreen Creative','Software Developer','Mar 2025 – Present','I build and maintain Laravel features, tune performance and coordinate releases with the product team.'],
        ['Creativeitem','Software Developer','Nov 2022 – Feb 2025','I developed features for Laravel products and worked with the team on bug fixes and product updates.'],
        ['BDTask Ltd','Support Engineer','Jan 2022 – Oct 2022','I investigated customer issues with developers and wrote guides for common software workflows.'],
    ]; ?>
    <div class="profile">
        <figure class="photo">
            <img loading="<?=$full?'eager':'lazy'?>" src="assets/projects/roky.webp" width="560" height="560" alt="Roky Hossain">
            <figcaption><span>Roky Hossain</span><small><?php icon('map-pin') ?> Dhaka, Bangladesh</small></figcaption>
            <a href="contact" class="circle" aria-label="Contact Roky"><?php icon('arrow-up-right') ?></a>
        </figure>
        <div class="identity">
            <small class="kicker">About the developer</small>
            <<?=$heading?>>Hi, I'm <em>Roky.</em></<?=$heading?>>
            <p>I'm the developer behind RokByte. I build Laravel products for people who run streaming services, teach online and help customers.</p>
            <p>I started in technical support. Today, I still approach a new feature by asking where someone gets stuck and what would make their next step easier.</p>
            <div class="skill-set" aria-label="Technologies and experience">
            <?php foreach ([
                ['layers','Laravel'],['settings','Rust'],['triangle','Next.js'],
                ['braces','TypeScript'],['hexagon','Node.js'],['code','PHP'],
                ['database','MySQL'],['plug','REST APIs'],['server','Linux Servers']
            ] as [$symbol,$tech]): ?>
                <span><?php icon($symbol) ?><?=e($tech)?></span>
            <?php endforeach ?>
            </div>
            <?php if (!$full): ?>
            <a class="link" href="about">Explore my experience <?php icon('arrow-up-right') ?></a>
            <?php else: ?>
            <a class="link" href="projects">See what I've built <?php icon('arrow-up-right') ?></a>
            <?php endif ?>
        </div>
    </div>
    <?php if ($full): ?>
    <section class="expertise">
        <small class="kicker">Technical focus</small>
        <h2>From interface <em>to server.</em></h2>
        <div class="focus-grid">
        <?php foreach ([
            ['panels-top-left','Frontend','I use Next.js and TypeScript to build responsive interfaces with clear loading, error and success states.'],
            ['braces','Backend','I work with Laravel, PHP, Node.js and Rust. My backend work includes REST APIs, integrations and MySQL databases.'],
            ['server','Server experience','I work with Linux servers and Docker to deploy applications, manage environments and troubleshoot production issues.']
        ] as [$icon,$label,$summary]): ?>
            <article><?php icon($icon) ?><h3><?=e($label)?></h3><p><?=e($summary)?></p></article>
        <?php endforeach ?>
        </div>
    </section>
    <div class="career">
        <div><small class="kicker">My path</small><h2>Work <em>experience</em></h2></div>
        <div><?php foreach ($roles as [$company,$role,$dates,$summary]): ?>
        <article><small><?=e($dates)?></small><h3><?=e($company)?></h3><strong><?=e($role)?></strong><p><?=e($summary)?></p></article>
        <?php endforeach ?></div>
    </div>
    <h2>My <em>education</em></h2>
    <div class="education"><div><?php icon('graduation-cap') ?><small class="degree"><?php icon('check') ?> Completed</small><h3>BSc in Computer Science &amp; Engineering</h3><p>Dhaka International University</p></div>
    <div><?php icon('book-open') ?><h3>Diploma in Engineering</h3><p>Chapai Nawabganj Polytechnic Institute</p></div>
    <div><?php icon('school') ?><h3>HSC in Business Studies</h3><p>Higher Secondary Certificate</p></div></div>
    <?php endif;
}

function faqItems() {
    return json_decode(file_get_contents(__DIR__.'/questions.json'), true, 512, JSON_THROW_ON_ERROR);
}
function questions($limit = null) {
    foreach (array_slice(faqItems(),0,$limit) as $i=>$entry):
        [$question,$answer]=$entry; ?>
    <details class="question" data-topic="<?=e($entry[2] ?? 'General')?>"><summary><span><?=e($question)?></span></summary><p><?=e($answer)?></p></details>
    <?php endforeach;
}

function testimonials($config) {
    $sample = !$config['testimonials'];
    $quotes = $config['testimonials'] ?: [
        ['quote'=>'We could try the booking flow on our phones before the rest of the site was ready. That made it easy to spot the step our customers would miss.','author'=>'Booking platform scenario'],
        ['quote'=>'Our support team wanted to see which tickets needed a reply. The new queue put that answer right on the first screen.','author'=>'Help desk scenario'],
    ]; ?>
    <div class="reviews" id="testimonials" aria-label="Client testimonials" role="region">
    <div class="reviews-title"><small class="kicker">Testimonials</small><h2>Client <em>voices.</em></h2>
    <?php if($sample): ?><p>Sample quotes for illustration only.</p><?php endif ?>
    <div class="review-controls" hidden>
        <button class="circle" aria-label="Previous testimonial"><?php icon('arrow-left') ?></button>
        <span>01 / <?=sprintf('%02d',count($quotes))?></span>
        <button class="circle" aria-label="Next testimonial"><?php icon('arrow-right') ?></button>
    </div></div>
    <div class="reviews-stage">
    <svg class="waves" viewBox="0 0 700 200" preserveAspectRatio="none" aria-hidden="true">
    <?php for ($j=0;$j<22;$j++): ?>
        <path d="M -30 <?=80+$j*5?> Q 180 <?=220-$j*5?> 355 <?=125+$j*3?> T 750 <?=10+$j*6?>" />
    <?php endfor ?></svg>
    <div aria-live="polite" aria-atomic="true">
    <?php foreach ($quotes as $quote): ?>
        <figure><span aria-hidden="true">“</span>
        <blockquote><?=e($quote['quote'])?></blockquote>
        <figcaption><?=e(($sample?'Sample · ':'').$quote['author'])?></figcaption></figure>
    <?php endforeach ?>
    </div></div></div>
<?php }


