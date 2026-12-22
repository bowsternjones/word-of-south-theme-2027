<?php
/**
 * Editable fields for the 2027 pages (Advanced Custom Fields).
 * Each page shows these boxes in its edit screen. Until a page is saved, the
 * defaults below are what the site shows.
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

// template => tab => field => array( label, type, default, help ).
function wos27_fields() {
	static $fields = null;
	if ( null !== $fields ) {
		return $fields;
	}
	$fields = array(
		'page-member.php' => array(
			'Opening' => array(
				'title' => array( 'Headline', 'text', 'Become a Word of South Sustaining Member!', '' ),
				'case' => array( 'Introduction', 'textarea', 'Please join us in becoming a Sustaining Member of the unique cultural experience that is Word of South. This event takes place annually in the heart of beautiful Tallahassee, Cascades Park, and showcases local and national authors and musicians. A majority of the events are free to the public, and with your support, we can keep it that way!', '' ),
				'choose_btn' => array( 'First button', 'text', 'Choose your level', '' ),
				'meet_btn' => array( 'Second button', 'text', 'Meet our members', '' ),
				'meet_btn_url' => array( 'Second button link', 'text', '/sustaining-members/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
			),
			'Benefits' => array(
				'perks_title' => array( 'Heading', 'text', 'As a Sustaining Member you will receive:', '' ),
				'perks' => array( 'Benefits', 'textarea', 'Preferred parking throughout the weekend
Access to VIP lounge
Recognition on the Word of South website
First Access to our Artist Lineup Reveal in February', 'One item per line.' ),
			),
			'Levels' => array(
				'levels_title' => array( 'Heading', 'text', 'Sustaining Membership Levels', '' ),
				'name_300' => array( '$300 level name', 'text', 'Sustaining Members', 'Prices and donate button wording are tied to your payment processor and can only be changed in the theme files.' ),
				'list_300' => array( '$300 benefits', 'textarea', 'VIP parking pass
VIP tent access for catered lunch, beverages, and snacks (wristbands for two people Saturday and Sunday, four in total)
Invitation to thank you party/artist reveal
Name displayed on website', 'One item per line.' ),
				'name_500' => array( '$500 level name', 'text', 'Super Sustaining Members', '' ),
				'list_500' => array( '$500 benefits', 'textarea', 'VIP parking pass
VIP tent access for catered lunch, beverages, and snacks (wristbands for two people Saturday and Sunday, four in total)
Invitation to thank you party/artist reveal
Name displayed on website
Book bundle
Invitation to artist party Saturday evening of festival
Access to reserved seating Saturday night show', 'One item per line.' ),
				'name_1000' => array( '$1,000 level name', 'text', 'Festival Friend Members', '' ),
				'list_1000' => array( '$1,000 benefits', 'textarea', 'VIP parking passes
VIP tent access for catered lunch, beverages, and snacks (wristbands for four people Saturday and Sunday, eight in total)
Invitation to thank you party/artist reveal
Name displayed on website
Book bundle
Invitation to artist party Saturday evening of festival
Access to reserved seating Saturday night show
Drink vouchers for Friday night show (tickets to performance available <a href="https://theadderleyamphitheater.com/" target="_blank" rel="noopener">here</a>)
Option to guest read on Literacy Lane
Voucher for two merch items', 'One item per line.' ),
				'young' => array( '35 or younger note', 'textarea', 'If you are <strong>35 or younger</strong>, you can enjoy all the benefits of a Sustaining Member for just $100.', 'The $100 buttons charge $100.' ),
				'fee' => array( 'Processing fee note', 'textarea', 'When you choose your sustaining level, you will have the option to chip in additional dollars to cover the cost of the processing fee. Thank you for considering covering this cost for Word of South. With your contributions we can continue to provide high quality events, free of charge, for our community.', '' ),
				'corporate' => array( 'Corporate sponsor note', 'textarea', '*If you are contributing as a corporate sponsor, please do not use this page. Email <a href="mailto:wordofsouthfestival@gmail.com">wordofsouthfestival@gmail.com</a> to request a private payment link.', '' ),
			),
			'Closing' => array(
				'gift_title' => array( 'Thank-you heading', 'text', 'Your generous gift will help continue this festival for years to come.', '' ),
				'gift_text' => array( 'Thank-you text', 'textarea', 'Thank you for joining us in making literature and music accessible to all in our community.', '' ),
				'gift_btn' => array( 'Button', 'text', 'Thank You to Our Sustaining Members', '' ),
				'gift_btn_url' => array( 'Button link', 'text', '/sustaining-members/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'check_title' => array( 'Check heading', 'text', 'If you’d prefer, please send a check to:', '' ),
				'address' => array( 'Mailing address', 'textarea', 'Word of South
PO Box 861
Tallahassee, FL 32302', '' ),
				'email_note' => array( 'Email note', 'textarea', 'Please be sure to include your email address so we can be sure you receive festival updates and your invitation to the thank you party.', '' ),
				'privacy' => array( 'Privacy statement', 'textarea', 'Word of South will never share your name, contact information, or credit card number with an outside entity or individual. Word of South will keep your name and contact information to communicate with you regarding the Word of South Festival, annual events, and to send your Sustaining Member or Sponsor packet to you, but will never use your information to promote events or products unrelated to the Word of South Festival.', '' ),
			),
		),
		'page-contact-2027.php' => array(
			'Opening and asking' => array(
				'title' => array( 'Headline', 'text', 'Contact', '' ),
				'ask_title' => array( 'Question heading', 'text', 'Interested in participating in Word of South Festival?', '' ),
				'ask_text' => array( 'Question text', 'textarea', "Writers and Musicians—while we’re happy to receive your submissions for participation, please note that Word of South is primarily a by-invitation-only festival and we receive many inquires. We are no longer accepting submissions for 2027.", '' ),
				'list_title' => array( 'List heading', 'text', 'For all other inquiries, please choose from the list below:', '' ),
			),
			'Contacts' => array(
				'r1_label' => array( 'Contact 1 topic', 'text', 'General festival inquiries', '' ),
				'r1_note' => array( 'Contact 1 note', 'text', 'Including artist and vendor queries.', '' ),
				'r1_who' => array( 'Contact 1 name and role', 'text', 'Sara Marchessault, WOS Director', '' ),
				'r1_email' => array( 'Contact 1 email', 'text', 'wordofsouthfestival@gmail.com', '' ),
				'r2_label' => array( 'Contact 2 topic', 'text', 'Press information', '' ),
				'r2_note' => array( 'Contact 2 note', 'text', 'On our artists, or requests for artist interviews or press kits.', '' ),
				'r2_who' => array( 'Contact 2 name and role', 'text', 'Caroline Benson, BowStern', '' ),
				'r2_email' => array( 'Contact 2 email', 'text', '[address removed]', '' ),
				'r3_label' => array( 'Contact 3 topic', 'text', 'Sponsorship queries', '' ),
				'r3_note' => array( 'Contact 3 note', 'text', '', '' ),
				'r3_who' => array( 'Contact 3 name and role', 'text', 'Mark Mustian, President and Founder', '' ),
				'r3_email' => array( 'Contact 3 email', 'text', 'president@wordofsouthfestival.com', '' ),
				'r4_label' => array( 'Contact 4 topic', 'text', 'Sustaining Member queries', '' ),
				'r4_note' => array( 'Contact 4 note', 'text', '', '' ),
				'r4_who' => array( 'Contact 4 name and role', 'text', 'Angie Sipple', '' ),
				'r4_email' => array( 'Contact 4 email', 'text', 'member@wordofsouthfestival.com', '' ),
				'r5_label' => array( 'Contact 5 topic', 'text', 'Production, staging and logistics', '' ),
				'r5_note' => array( 'Contact 5 note', 'text', 'For artists with questions about event production.', '' ),
				'r5_who' => array( 'Contact 5 name and role', 'text', 'Mark Striffler, Festival Producer', '' ),
				'r5_email' => array( 'Contact 5 email', 'text', '[address removed]', '' ),
			),
			'Venue' => array(
				'venue_lead' => array( 'Venue sentence, before the link', 'text', 'For information about the Word of South venue,', '' ),
				'venue_link' => array( 'Venue link text', 'text', 'please click here', '' ),
				'venue_url' => array( 'Venue link address', 'text', 'https://wordofsouthfestival.com/venue/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
			),
		),
		'page-tickets-2027.php' => array(
			'Event and tickets' => array(
				'title' => array( 'Headline', 'text', 'Get Tickets: Earth, Wind & Fire', '' ),
				'lead' => array( 'Introduction', 'textarea', "More than 100 million albums sold, Rock and Roll Hall of Famers, and winners of 9 Grammys, including one for Lifetime Achievement, Earth, Wind & Fire is returning to Tallahassee! We are thrilled to welcome Earth, Wind & Fire to kick off the 2026 Word of South Festival at the Adderley Amphitheater in Cascades Park on Friday, April 24, 2026.", '' ),
				'buy_title' => array( 'Purchase heading', 'text', 'Purchase tickets', '' ),
				'buy_label' => array( 'Purchase button', 'text', 'Purchase tickets', '' ),
				'buy_url' => array( 'Purchase button link', 'text', 'https://www.etix.com/ticket/p/59147847/earthwind-fire-tallahassee-the-adderley-amphitheater-at-cascades-park', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'info_title' => array( 'Information heading', 'text', '2026 Word of South Tickets', '' ),
				'info_text' => array( 'Information text', 'textarea', "All Word of South festival events and shows are free, with the exception of the Earth, Wind & Fire performance on Friday, April 24, 2026. You do not need a ticket to attend any Word of South event April 25–26, 2026.", '' ),
			),
		),
		'page-venue-2027.php' => array(
			'Intro' => array(
				'title' => array( 'Headline', 'text', 'Venue', '' ),
				'lead' => array( 'Introduction', 'textarea', 'Cascades Park is where Tallahassee began, surrounding a cascading stream that served as a catalyst for locating the Florida Capitol just a few blocks away. Over the years it has been used for various municipal purposes, including hosting minor league baseball, before its complete refurbishment and reopening in 2014. <a href="https://www.capitalcityamphitheater.com/">Click here for information regarding the Adderley Amphitheater at the park</a>, and for directions and parking information.', '' ),
				'faq_title' => array( 'Questions heading', 'text', 'Frequently asked questions', '' ),
			),
			'Questions and answers' => array(
				'q1' => array( 'Question 1', 'text', 'Can I bring my dog?', '' ),
				'a1' => array( 'Answer 1', 'textarea', 'Yes! Your furry friend will love Cascades Park. Please note that dogs are not allowed in the Capital City Amphitheater, including the grass area.', '' ),
				'q2' => array( 'Question 2', 'text', 'Can I bring a cooler?', '' ),
				'a2' => array( 'Answer 2', 'textarea', 'Park rules do not allow coolers. However, there will be food and drink vendors at the park during the festival.', '' ),
				'q3' => array( 'Question 3', 'text', 'Is there a dress code?', '' ),
				'a3' => array( 'Answer 3', 'textarea', 'No. However, the venue is outdoors, so be sure to check the weather and dress accordingly. It’s usually windy at Cascades Park. Don’t forget your hat and sunscreen!', '' ),
				'q4' => array( 'Question 4', 'text', 'Do I need a ticket to enter the park?', '' ),
				'a4' => array( 'Answer 4', 'textarea', 'Tickets are needed for Friday, April 24, to see Earth, Wind &amp; Fire in the Adderley Amphitheater. <a href="/tickets/">Get your tickets here.</a> All performances Saturday and Sunday of Word of South weekend are free and tickets are not required.', '' ),
				'q5' => array( 'Question 5', 'text', 'Where can I park?', '' ),
				'a5' => array( 'Answer 5', 'textarea', 'Please see the adjacent venue map for parking areas. All State of Florida parking lots and garages labeled here are free and open Word of South weekend starting 6pm Friday and through Sunday.', '' ),
				'q6' => array( 'Question 6', 'text', 'Where can I sit?', '' ),
				'a6' => array( 'Answer 6', 'textarea', 'Word of South has open seating for all performances except the Friday night headliner, which requires a ticket. On Saturday and Sunday, blankets are welcome, as well as stadium seats or low-sitting beach chairs. Chairs will be provided at all stages this year, but you may want to bring your own to guarantee you have a seat.', '' ),
				'q7' => array( 'Question 7', 'text', 'Is the park wheelchair accessible? Is handicap parking available?', '' ),
				'a7' => array( 'Answer 7', 'textarea', 'Yes, there is wheelchair accessibility throughout Cascades Park. Every parking lot has designated handicap parking, including the parking garages.', '' ),
				'q8' => array( 'Question 8', 'text', 'How do I access the AC Marriott Ballroom Stage?', '' ),
				'a8' => array( 'Answer 8', 'textarea', 'This stage is located in the ballroom of the Marriott AC, the new hotel at Cascades Park. The Marriott may be entered through the hotel main entrance on Gadsden St. or the hotel plaza facing Gaines St. To access the hotel plaza, use the stairs directly behind the Amphitheater. (Need an elevator? Ask a festival volunteer for assistance.) The ballroom is on the same floor as the bar. Look for Word of South signage.', '' ),
				'q9' => array( 'Question 9', 'text', 'How do I access the Champions First Credit Union Stage on the AC Marriott Plaza?', '' ),
				'a9' => array( 'Answer 9', 'textarea', 'This is located on the hotel plaza facing Gaines St. Take the staircase behind the Amphitheater up to the hotel plaza and you’ll see the stage. Look for Word of South signage. (Need an elevator? Ask a festival volunteer for assistance.)', '' ),
				'q10' => array( 'Question 10', 'text', 'How do I access the Flamingo Magazine Stage?', '' ),
				'a10' => array( 'Answer 10', 'textarea', 'This is located in the Parkview Event space overlooking Cascades Park. The entrance is from the plaza facing Gaines St. Take the staircase behind the Amphitheater up to the hotel plaza and look for Word of South signage. (Need an elevator? Ask a festival volunteer for assistance.)', '' ),
				'q11' => array( 'Question 11', 'text', 'Where is Cascades Park located?', '' ),
				'a11' => array( 'Answer 11', 'textarea', 'Cascades Park is located in the heart of downtown Tallahassee, FL. The address is 1001 S. Gadsden St., Tallahassee, FL 32301. Directions to Cascades Park: <a href="https://www.DiscoverCascades.com">www.DiscoverCascades.com</a>.', '' ),
				'q12' => array( 'Question 12', 'text', 'What if it rains?', '' ),
				'a12' => array( 'Answer 12', 'textarea', 'In the event of rain, Word of South performances will be moved to alternate venues. Please check this website, Word of South social media pages, or the Word of South app for schedule and location changes.', '' ),
				'q13' => array( 'Question 13', 'text', 'I’m interested in volunteering – where do I sign up?', '' ),
				'a13' => array( 'Answer 13', 'textarea', 'We’re so glad you asked! Please join us as a Word of South volunteer. <a href="/volunteer/">Sign up as a volunteer.</a>', '' ),
			),
		),
		'page-visit-2027.php' => array(
			'Opening and days' => array(
				'title' => array( 'Headline', 'text', 'Plan your weekend', '' ),
				'intro' => array( 'Introduction', 'textarea', 'Cascades Park, Tallahassee. April 9–11, 2027. Pick your day, then find your parking and your stage.', '' ),
				'fri_title' => array( 'Friday heading', 'text', 'Friday', '' ),
				'fri_text' => array( 'Friday text', 'textarea', 'We kick off Friday night with a ticketed performance at the Adderley Amphitheater. Headliner to be announced.', '' ),
				'fri_link' => array( 'Friday link', 'text', 'Get tickets', '' ),
				'fri_link_url' => array( 'Friday link address', 'text', '/tickets/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'sat_title' => array( 'Saturday heading', 'text', 'Saturday', '' ),
				'sat_text' => array( 'Saturday text', 'textarea', 'Free all day, with writers and musicians from across the country. Literacy Lane is open for kids.', '' ),
				'sat_link' => array( 'Saturday link', 'text', 'Literacy Lane', '' ),
				'sat_link_url' => array( 'Saturday link address', 'text', '/kids/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'sun_title' => array( 'Sunday heading', 'text', 'Sunday', '' ),
				'sun_text' => array( 'Sunday text', 'textarea', 'A second free day of writers and musicians in the park.', '' ),
				'sun_link' => array( 'Sunday link', 'text', 'See the schedule', '' ),
				'sun_link_url' => array( 'Sunday link address', 'text', '/schedule/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'lede' => array( 'Welcome, large text', 'textarea', 'Tallahassee in the springtime is a beautiful place to be.<br>If you’re thinking about coming for a visit, Word of South weekend is the perfect time!', '' ),
				'welcome' => array( 'Welcome paragraph', 'textarea', '<strong>Saturday and Sunday</strong> you can enjoy two days of free (that’s right, <strong>FREE!</strong>) appearances of writers and musicians from across the country. All events are in Cascades Park, which has ample free parking, access to local restaurants, food truck options, and plenty of pretty places to enjoy the outdoors.', '' ),
			),
			'Park guide' => array(
				'map_caption' => array( 'Map caption', 'textarea', '<strong>2026 park map.</strong> The 2027 map is not out yet. Select the map to open it full size.', '' ),
				'parking_title' => array( 'Parking heading', 'text', 'Parking', '' ),
				'parking_text' => array( 'Parking text', 'textarea', 'Cascades Park has ample free parking.', '' ),
				'parking' => array( 'Parking locations', 'textarea', 'Garage A | East St. Augustine Street
Garage 1 | East Bloxham Street
Garage C | East Gaines Street and South Monroe Street
Accessible | North lot and off Myers Park Drive', 'One per line, written as: Name | Location' ),
				'stages_title' => array( 'Stages heading', 'text', 'Stages', '' ),
				'stages' => array( 'Stages', 'textarea', 'Adderley Amphitheater
FSU Student Union Stage
Salvation South Stage
Flamingo Magazine Stage
The Ology Troubadours Stage
AC Marriott Ballroom Stage
Champions First Credit Union Stage on AC Plaza
Amicus Brewing Stage
Literacy Lane', 'One per line. They are numbered in this order.' ),
				'stage_note' => array( 'Stage note', 'text', 'Numbers match the 2026 park map.', '' ),
				'food_title' => array( 'Food heading', 'text', 'Eat and drink', '' ),
				'food' => array( 'Food text', 'textarea', 'Food trucks, the Ology Beer Garden, the Midtown Reader Bookstore and the Vendor Promenade are all in the park, with local restaurants close by. Information and first aid are beside the amphitheater.', '' ),
			),
			'Kids, hotels and sign-up' => array(
				'kids_title' => array( 'Kids heading', 'text', 'Kids at Literacy Lane', '' ),
				'kids_text' => array( 'Kids text', 'textarea', 'Word of South also includes an area for children and families on Saturday. Literacy Lane will have a STEAM bus you can visit, authors reading stories for kids, musicians keeping kids moving, and other activities. Plus, kids that come to Word of South leave with at least one free book!', '' ),
				'kids_btn' => array( 'Kids button', 'text', 'Kids programming', '' ),
				'kids_btn_url' => array( 'Kids button link', 'text', '/kids/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'closing' => array( 'Closing line', 'textarea', 'Come and celebrate artists you may know, discover new music, and bring home stories to enjoy throughout the year. We look forward to hosting you!', '' ),
				'stay_title' => array( 'Hotels heading', 'text', 'Stay the weekend', '' ),
				'stay_text' => array( 'Hotels text', 'text', 'Hotels in the area.', '' ),
				'hotels' => array( 'Hotels', 'textarea', 'Hyatt House | https://www.hyatt.com/hyatt-house/en-US/tlhxt-hyatt-house-tallahassee-capitol-university?src=adm_sem_crp_chico_crp_ppc_NAM-UnitedStates-FL-Tallahassee-HH-TLHXT_google_Evergreen2022_e_hyatt%20house%20tallahassee&gad_source=1&gclid=CjwKCAiAnpy9BhAkEiwA-P8N4if3RApwJem_ByBWcvWQJvTs_XRCb56uYBj1lWng0kfPg-OWjCGI_xoC6YEQAvD_BwE
Hampton Inn | https://www.hilton.com/en/hotels/tlhtchx-hampton-suites-tallahassee-capitol-university/?SEO_id=GMB-AMER-HX-TLHTCHX&y_source=1_ODg5Mzk0NS03MTUtbG9jYXRpb24ud2Vic2l0ZQ%3D%3D
Doubletree | https://www.hilton.com/en/hotels/thlapdt-doubletree-tallahassee/?SEO_id=GMB-AMER-DT-THLAPDT&y_source=1_MTM3MjU0MC03MTUtbG9jYXRpb24ud2Vic2l0ZQ%3D%3D', 'One per line, written as: Name | Web address' ),
				'tourism_btn' => array( 'Tourism button', 'text', 'More about Tallahassee', '' ),
				'tourism_btn_url' => array( 'Tourism button link', 'text', 'https://visittallahassee.com', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'signup_title' => array( 'Sign-up heading', 'text', 'Be the first to hear what’s next', '' ),
				'signup_text' => array( 'Sign-up text', 'textarea', 'Sign up to win prizes and for exclusive updates about this year’s festival.', '' ),
				'signup_btn' => array( 'Sign-up button', 'text', 'Sign up for updates', '' ),
				'signup_btn_url' => array( 'Sign-up button link', 'text', '/sign-up-for-updates/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
			),
		),
		'page-bookclub-2027.php' => array(
			'Meetings' => array(
				'meet_title' => array( 'Meetings heading', 'text', 'Meeting times', '' ),
				'meet_text' => array( 'Meeting times', 'textarea', 'Date: TBD', 'One meeting per line.' ),
				'meet_note' => array( 'Note under the times', 'textarea', 'From January to April, we’ll be hosting a variety of community events leading up to a special author meet-and-greet at the Word of South Festival.', '' ),
			),
			'The book' => array(
				'book_label' => array( 'Small label', 'text', '2026 One Book Tally selection', '' ),
				'book_title' => array( 'Book title', 'text', 'Playground', '' ),
				'book_author' => array( 'Author', 'text', 'Richard Powers', '' ),
				'book_text' => array( 'About the book', 'textarea', 'Playground by Richard Powers is a sweeping novel of four intertwined lives, the vast open ocean, and the impossible choices that test the limits of humanity.', '' ),
			),
			'One Book Tally' => array(
				'intro' => array( 'Introduction', 'textarea', "We believe that communities that read together, grow together. Out of this belief, Let’s Read!, Midtown Reader’s charitable initiative in partnership with the Community Foundation of North Florida, Word of South Festival of Literature and Music, and Leon County Library System, is excited to announce: One Book Tally.\n\nOne Book Tally invites our community to read, discuss, and connect over one book.\n\nTo make sure everyone has access, Let’s Read! will be gifting 2,000 copies of Playground to local libraries, colleges, and community spaces. We can’t wait to read with you and celebrate the power of a great story!", 'Leave a blank line between paragraphs.' ),
			),
			'Distribution locations' => array(
				'places_title' => array( 'Locations heading', 'text', 'Distribution locations', '' ),
				'places' => array( 'Locations', 'textarea', "Midtown Reader | 1123 Thomasville Rd, Tallahassee, FL 32303
Leon County Library Bruce J. Host Northeast Branch | 5513 Thomasville Rd, Tallahassee, FL 32312
Leon County Library Dr. B.L. Perry, Jr. Branch | 2817 South Adam Street, Tallahassee, FL 32301
Leon County Library Eastside Branch | 1583 Pedrick Road, Tallahassee, FL 32317
Leon County Library Jane G. Sauls Fort Braden Branch | 16327 Blountstown Highway, Tallahassee, FL 32310
Leon County Library Lake Jackson Branch | 3840 N Monroe St Apartment 300, Tallahassee, FL 32303
Leon County Library LeRoy Collins Leon County Main Library | 200 West Park Avenue, Tallahassee, FL 32301
Leon County Library Woodville Branch | 8000 Old Woodville Road, Tallahassee, FL 32305
Florida State University Strozier Library | 116 Honors Way, Tallahassee, FL 32304", 'One per line: Name | Address' ),
			),
		),
		'homepage-2027.php' => array(
			'Three blocks' => array(
				'b1_title' => array( 'Left heading', 'text', 'Level up your weekend', '' ),
				'b1_text' => array( 'Left text', 'textarea', 'Sustaining Members get preferred parking, preferred seating at main-stage shows and the VIP lounge.', '' ),
				'b1_link' => array( 'Left link', 'text', 'Become a member', '' ),
				'b1_link_url' => array( 'Left link address', 'text', '/membership/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'b2_title' => array( 'Middle heading', 'text', 'Plan your visit', '' ),
				'b2_text' => array( 'Middle text', 'textarea', 'Parking, getting around Cascades Park and everything you need for the weekend.', '' ),
				'b2_link' => array( 'Middle link', 'text', 'Visit us', '' ),
				'b2_link_url' => array( 'Middle link address', 'text', '/visit-us/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'b3_title' => array( 'Right heading', 'text', 'Kids at Literacy Lane', '' ),
				'b3_text' => array( 'Right text', 'textarea', 'Books, stories and performances for young readers and their families.', '' ),
				'b3_link' => array( 'Right link', 'text', 'Kids programming', '' ),
				'b3_link_url' => array( 'Right link address', 'text', '/kids/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
			),
			'Statement and artists' => array(
				'st1' => array( 'Statement, first word', 'text', 'Authors', '' ),
				'st_and' => array( 'Statement, joining word', 'text', 'and', '' ),
				'st2' => array( 'Statement, second word', 'text', 'musicians.', '' ),
				'st_accent' => array( 'Statement, accent phrase', 'text', 'Same stage.', '' ),
				'presented' => array( 'Sponsor label', 'text', 'Presented by', '' ),
				'about' => array( 'About the festival', 'textarea', 'Word of [South], a festival of literature and music, is a unique blend of writers and musicians and an exploration of the relationship between the two disciplines. Beginning with our first festival in 2015, the festival showcases authors who write about music, musicians who also are authors, authors and musicians trading places, and everything in between.

We’re especially proud of our “mu-aushups”: authors and musicians appearing together (some of whom have never met), as well as our cookbook authors, kids programming and musical performances of every genre--we’ve got gospel and HipHop, pop and bluegrass, jazz and country, Americana and R&B. Bring the whole family, and come see what’s down South!', 'Shown under the sponsor logo. Leave a blank line between paragraphs.' ),
				'artists_title' => array( 'Artists heading', 'text', '2026 Artists', '' ),
				'artists' => array( 'Featured artists', 'relationship', array( 11298, 11430, 11472, 11517 ), 'Pick up to four. Drag to reorder.' ),
				'artists_all' => array( 'All artists link', 'text', 'All Artists', '' ),
				'artists_all_url' => array( 'All artists link address', 'text', '/artists/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'zoom' => array( 'Large line over the photos', 'text', 'A festival of literature & music since 2015', '' ),
			),
			'Sign-up and sponsors' => array(
				'signup_title' => array( 'Sign-up heading', 'text', 'Be the first to hear what’s next', '' ),
				'signup_text' => array( 'Sign-up text', 'textarea', 'Lineup news, schedule updates and prizes, straight to your inbox.', '' ),
				'signup_btn' => array( 'Sign-up button', 'text', 'Sign up for updates', '' ),
				'signup_btn_url' => array( 'Sign-up button link', 'text', '/sign-up-for-updates/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'sponsors_title' => array( 'Sponsors heading', 'text', 'Thank you to our sponsors', '' ),
				'sponsors_btn1' => array( 'First button', 'text', 'Become a sponsor', '' ),
				'sponsors_btn1_url' => array( 'First button link', 'text', 'mailto:president@wordofsouthfestival.com?subject=Sponsorship%20Signup', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'sponsors_btn2' => array( 'Second button', 'text', 'All sponsors', '' ),
				'sponsors_btn2_url' => array( 'Second button link', 'text', '/sponsors/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'sponsors_note' => array( 'Sponsor note', 'textarea', 'Sponsors keep this festival free for everyone. Email <a href="mailto:wordofsouthfestival@gmail.com">wordofsouthfestival@gmail.com</a> to find out how.', '' ),
			),
			'Header and footer' => array(
				'site_promo' => array( 'Top strip message', 'text', 'Sign up to win prizes and for exclusive updates about this year’s festival', 'These apply to every redesigned page.' ),
				'site_promo_link' => array( 'Top strip link', 'text', 'Sign up', '' ),
				'site_promo_url' => array( 'Top strip link address', 'text', '/sign-up-for-updates/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'site_tickets' => array( 'Tickets button label', 'text', 'Tickets', '' ),
				'site_tickets_url' => array( 'Tickets button link', 'text', '/tickets/', 'A page on this site like /schedule/, a full web address, or mailto:name@example.com' ),
				'site_footer' => array( 'Footer links', 'textarea', 'Contact | /contact/
Sponsors | /sponsors/
Membership | /membership/', 'One per line, written as: Name | address' ),
				'site_facebook' => array( 'Facebook address', 'text', 'https://www.facebook.com/wordofsouthfestival', '' ),
				'site_instagram' => array( 'Instagram address', 'text', 'https://www.instagram.com/WordOfSouthFest/', '' ),
				'site_x' => array( 'X address', 'text', 'https://twitter.com/WordOfSouthFest', '' ),
				'site_spotify' => array( 'Spotify address', 'text', 'https://open.spotify.com/user/wordofsouthfest?si=e0fb32972e15479f', '' ),
			),
		),
	);
	return $fields;
}

// Saved value for the current page, or the default if it has never been saved.
function wos27_val( $key ) {
	$id    = get_queried_object_id();
	$value = function_exists( 'get_field' ) ? get_field( 'w27_' . $key, $id, false ) : null;
	if ( null !== $value && false !== $value ) {
		return $value;
	}
	foreach ( wos27_fields()[ get_page_template_slug( $id ) ] ?? array() as $fields ) {
		if ( isset( $fields[ $key ] ) ) {
			return $fields[ $key ][2];
		}
	}
	return '';
}

/*
 * Header and footer values are shared by every 2027 page. They are saved on the
 * front page (the Homepage 2027 template), under "Header and footer".
 */
function wos27_site( $key ) {
	$home    = (int) get_option( 'page_on_front' );
	$default = wos27_fields()['homepage-2027.php']['Header and footer'][ $key ][2];
	$value   = null;
	if ( function_exists( 'get_field' ) && 'homepage-2027.php' === get_page_template_slug( $home ) ) {
		$value = get_field( 'w27_' . $key, $home, false );
	}
	return ( null === $value || false === $value ) ? $default : (string) $value;
}

// A cleared address box falls back to the default.
function wos27_site_url( $key ) {
	$url = trim( wos27_site( $key ) );
	return esc_url( '' === $url ? wos27_fields()['homepage-2027.php']['Header and footer'][ $key ][2] : $url );
}

// Link addresses. A cleared box falls back to the default so a button never goes nowhere.
function wos27_url( $key ) {
	$url = trim( (string) wos27_val( $key ) );
	if ( '' === $url ) {
		foreach ( wos27_fields()[ get_page_template_slug( get_queried_object_id() ) ] ?? array() as $fields ) {
			$url = $fields[ $key ][2] ?? $url;
		}
	}
	echo esc_url( $url );
}

/*
 * Text may hold links (web or mailto:) and basic formatting. Button labels and
 * the three homepage blocks are already inside a link, so a second link is removed
 * there; use the matching link box instead.
 */
function wos27_text( $key ) {
	$value = (string) wos27_val( $key );
	if ( preg_match( '/(btn\d?|_link|artists_all)$|^b\d_/', $key ) ) {
		return wp_kses( $value, array( 'br' => array(), 'strong' => array(), 'em' => array() ) );
	}
	return wp_kses_post( $value );
}

function wos27_t( $key ) {
	echo wos27_text( $key ); // phpcs:ignore WordPress.Security.EscapeOutput -- filtered in wos27_text().
}

function wos27_h( $key ) {
	wos27_t( $key );
}

function wos27_lines( $key ) {
	return array_values( array_filter( array_map( 'trim', explode( "\n", (string) wos27_val( $key ) ) ), 'strlen' ) );
}

// "Name | Value" lines.
function wos27_pairs( $key ) {
	$pairs = array();
	foreach ( wos27_lines( $key ) as $line ) {
		$pairs[] = array_map( 'trim', array_pad( explode( '|', $line, 2 ), 2, '' ) );
	}
	return $pairs;
}

add_action(
	'acf/init',
	function () {
		foreach ( wos27_fields() as $template => $tabs ) {
			$slug   = sanitize_key( str_replace( '.php', '', $template ) );
			$fields = array(
				array(
					'key'     => 'field_' . $slug . '_help',
					'label'   => 'Adding links',
					'type'    => 'message',
					'message' => 'To link words in any text box, type: &lt;a href="mailto:name@example.com"&gt;Email us&lt;/a&gt; (or put a web address in place of the mailto: part). Buttons and the homepage&rsquo;s three blocks have their own link boxes.',
				),
			);
			foreach ( $tabs as $tab => $list ) {
				$fields[] = array( 'key' => 'field_' . $slug . '_tab_' . sanitize_key( $tab ), 'label' => $tab, 'type' => 'tab' );
				foreach ( $list as $name => $f ) {
					$field = array(
						'key'           => 'field_' . $slug . '_' . $name,
						'name'          => 'w27_' . $name,
						'label'         => $f[0],
						'type'          => $f[1],
						'default_value' => $f[2],
						'instructions'  => $f[3],
					);
					if ( 'textarea' === $f[1] ) {
						$field['rows'] = max( 3, min( 10, substr_count( $f[2], "\n" ) + 2 ) );
					}
					if ( 'relationship' === $f[1] ) {
						$field['post_type']     = array( 'post' );
						$field['filters']       = array( 'search' );
						$field['return_format'] = 'id';
						if ( 'artists' === $name ) {
							$field['max'] = 4;
						}
					}
					$fields[] = $field;
				}
			}
			acf_add_local_field_group(
				array(
					'key'      => 'group_' . $slug,
					'title'    => 'Page content',
					'fields'   => $fields,
					'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => $template ) ) ),
					'position' => 'acf_after_title',
				)
			);
		}
	}
);

// These pages are built from the fields, so hide the unused text editor. Saved editor content is kept.
add_action(
	'load-post.php',
	function () {
		$id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
		if ( $id && isset( wos27_fields()[ get_page_template_slug( $id ) ] ) ) {
			remove_post_type_support( 'page', 'editor' );
		}
	}
);
