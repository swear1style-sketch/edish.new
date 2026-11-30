<?php defined( 'ABSPATH' ) || exit; ?>
<section id="feedback" class="l-sec" aria-labelledby="feedback-title">
	<div class="fb-panel m-slide">
		<div>
			<h2 class="m-text-7" id="feedback-title" data-motion="streak">Share your feedback</h2>
			<p class="m-text-5">Tell us what worked and what we could do better.</p>
		</div>
		<form class="fb-form" data-edish-form="feedback" action="#" method="post" novalidate data-motion="rise" data-enter="86%" data-items=":scope > *">
			<label class="m-field"><span class="m-field__label">Name</span><input name="name" type="text" autocomplete="name" maxlength="100" required></label>
			<label class="m-field"><span class="m-field__label">Email</span><input name="email" type="email" autocomplete="email" required></label>
			<label class="m-field fb-wide"><span class="m-field__label">Rating</span><select name="rating" required><option value="">Choose one</option><option value="5">5 - Excellent</option><option value="4">4 - Good</option><option value="3">3 - Okay</option><option value="2">2 - Poor</option><option value="1">1 - Very poor</option></select></label>
			<label class="m-field fb-wide"><span class="m-field__label">Message</span><textarea name="message" rows="4" maxlength="5000" required></textarea></label>
			<div class="fb-send fb-wide">
				<button class="m-btn" type="submit"><span class="m-btn__label">Send feedback</span></button>
				<p class="ct-status m-text-4" role="status" data-ok="Thanks, your feedback has been sent." data-error="Please fill in every field with a valid email."></p>
			</div>
		</form>
	</div>
</section>
