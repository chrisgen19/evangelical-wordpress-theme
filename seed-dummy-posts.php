<?php
/**
 * Dummy Post Seeder for Evangelical Theme
 *
 * HOW TO USE:
 * 1. Go to WP Admin > Appearance > Theme File Editor
 * 2. Open functions.php
 * 3. Add this line at the bottom:  require_once get_template_directory() . '/seed-dummy-posts.php';
 * 4. Visit any page on your site (this triggers the seeder)
 * 5. REMOVE that line from functions.php immediately after
 * 6. Delete this file when done
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Only run once
if ( get_option( 'evangelical_dummy_posts_seeded' ) ) {
    return;
}

function evangelical_seed_dummy_posts() {

    // Create categories
    $categories = array(
        'Theology'      => 'Exploring the deep truths of the Christian faith.',
        'Culture'       => 'Engaging with modern culture from a biblical perspective.',
        'Scripture'     => 'In-depth study of God\'s Word.',
        'Discipleship'  => 'Growing in faith and spiritual maturity.',
        'Apologetics'   => 'Defending the faith with reason and evidence.',
        'Church History' => 'Learning from the saints who came before us.',
    );

    $cat_ids = array();
    foreach ( $categories as $name => $desc ) {
        $term = wp_insert_term( $name, 'category', array( 'description' => $desc ) );
        if ( ! is_wp_error( $term ) ) {
            $cat_ids[ $name ] = $term['term_id'];
        } else {
            $existing = get_cat_ID( $name );
            if ( $existing ) {
                $cat_ids[ $name ] = $existing;
            }
        }
    }

    // Dummy posts data
    $posts = array(
        array(
            'title'    => 'Faith in the Secular Age: Maintaining a Robust Witness in a Post-Christian World',
            'category' => 'Theology',
            'content'  => 'The modern church finds itself at a crossroads. As Western culture increasingly moves away from its Christian foundations, believers face the challenge of faithfully engaging with skepticism without compromising the core tenets of the Gospel.

This is not a new challenge. The early church thrived in a pagan Roman Empire, and the Reformers stood firm against institutional corruption. What makes our moment unique is the sheer volume of competing worldviews and the speed at which ideas spread.

Charles Taylor, in his landmark work "A Secular Age," describes our current moment as one where belief in God is no longer axiomatic but is instead one option among many. For the church, this means we must learn to articulate our faith with both conviction and compassion.

The Apostle Peter wrote, "Always be prepared to give an answer to everyone who asks you to give the reason for the hope that you have. But do this with gentleness and respect" (1 Peter 3:15). This remains our calling.

We must resist two temptations: the temptation to retreat into a comfortable Christian subculture, and the temptation to accommodate the faith so thoroughly that it becomes indistinguishable from the surrounding culture. The path forward is one of faithful presence — being fully engaged in the world while remaining rooted in the timeless truths of Scripture.',
            'sticky'   => true,
        ),
        array(
            'title'    => 'The Historical Reliability of the Gospels',
            'category' => 'Apologetics',
            'content'  => 'Are the Gospel accounts historically reliable? This is perhaps the most important question in Christian apologetics, for if the Gospels are trustworthy, then we have good reason to believe in the life, death, and resurrection of Jesus Christ.

The evidence is compelling. The Gospels were written within the lifetimes of eyewitnesses. Luke, in his prologue, explicitly states that he carefully investigated everything from the beginning. The manuscript tradition for the New Testament is unparalleled in the ancient world, with over 5,800 Greek manuscripts.

Archaeological discoveries continue to confirm details mentioned in the Gospels. The Pool of Bethesda, Pontius Pilate\'s inscription at Caesarea, and the ossuary of Caiaphas the high priest all testify to the historical grounding of the Gospel narratives.

Furthermore, the criterion of embarrassment supports their authenticity — the authors included details that would have been embarrassing to the early church, such as the disciples\' frequent misunderstandings and Peter\'s denial. This is not the behavior of fabricators.',
        ),
        array(
            'title'    => 'Why Community Groups Matter More Than Ever',
            'category' => 'Discipleship',
            'content'  => 'In an age of increasing isolation and digital distraction, the biblical model of doing life together has never been more relevant. Community groups — sometimes called small groups, home groups, or life groups — provide the relational context that the New Testament envisions for Christian growth.

The book of Acts paints a vivid picture: "They devoted themselves to the apostles\' teaching and to fellowship, to the breaking of bread and to prayer" (Acts 2:42). This was not a Sunday-only faith but a daily rhythm of shared life.

Research consistently shows that people who are connected in small groups are more likely to grow in their faith, serve others, and remain committed to the local church. But the benefits go beyond statistics — community groups provide a space for vulnerability, accountability, and the kind of deep friendships that sustain us through life\'s trials.

Starting a community group doesn\'t require a seminary degree. It requires a willingness to open your home, share a meal, read Scripture together, and pray for one another. The early church changed the world from living rooms.',
        ),
        array(
            'title'    => 'Understanding Sola Gratia in Modern Context',
            'category' => 'Theology',
            'content'  => 'The Reformation cry of "Sola Gratia" — by grace alone — remains one of the most revolutionary ideas in human history. Against a medieval system that had turned salvation into a transaction, the Reformers recovered the biblical truth that our standing before God is entirely a gift.

But what does grace alone mean in a culture that prizes self-improvement, hustle, and earning your place? In many ways, the modern prosperity gospel represents a return to the very errors the Reformation corrected — the idea that God\'s favor can be earned through our efforts, our faith, or our financial giving.

The Apostle Paul could not have been clearer: "For it is by grace you have been saved, through faith — and this is not from yourselves, it is the gift of God — not by works, so that no one can boast" (Ephesians 2:8-9).

Understanding grace doesn\'t lead to passivity — it leads to gratitude. And gratitude, not guilt, is the proper motivation for the Christian life. When we truly grasp that we are loved not because of what we do but because of what Christ has done, we are set free to serve with joy rather than obligation.',
        ),
        array(
            'title'    => 'Glorifying God in the Workplace',
            'category' => 'Culture',
            'content'  => 'Work is not a curse — it is a calling. Before the fall, God placed Adam in the garden "to work it and take care of it" (Genesis 2:15). Work is part of God\'s original design for human flourishing.

Yet many Christians experience a sacred-secular divide. Sunday feels spiritual; Monday feels mundane. The doctrine of vocation — championed by Martin Luther and the Reformers — demolishes this false dichotomy. Every legitimate occupation, from accounting to zoology, can be an act of worship when performed with excellence and integrity for the glory of God.

Dorothy Sayers wrote, "The church\'s approach to an intelligent carpenter is usually confined to exhorting him not to be drunk and disorderly in his spare time, and to come to church on Sundays. What the church should be telling him is this: that the very first demand that his religion makes upon him is that he should make good tables."

Practical steps for glorifying God at work include: doing your work with excellence as unto the Lord, treating colleagues with dignity, maintaining integrity even when no one is watching, and looking for opportunities to serve and bless others in your workplace.',
        ),
        array(
            'title'    => 'Family Worship: A Practical Guide',
            'category' => 'Discipleship',
            'content'  => 'The idea of family worship can feel intimidating. Where do you start? How long should it last? What if your kids won\'t sit still?

The good news is that family worship doesn\'t need to be complicated. The goal is simple: to regularly gather your household to read God\'s Word, sing His praises, and pray together. Deuteronomy 6:6-7 instructs parents to teach God\'s commandments diligently, "when you sit at home and when you walk along the road, when you lie down and when you get up."

Here are some practical rhythms to consider: Start with just five minutes at dinner time. Read a short passage of Scripture — the Psalms, Proverbs, or the Gospels are great places to begin. Ask one simple question: "What does this tell us about God?" Close with a brief prayer.

For families with young children, consider using a children\'s Bible or catechism. The rhythm matters more than the length. A consistent five minutes will bear more fruit than an ambitious thirty-minute session that happens once and is abandoned.

The most powerful thing about family worship is not the content — it\'s the consistency. Your children will remember that your family paused every day to seek God together.',
        ),
        array(
            'title'    => 'The Unreached Peoples of 2026',
            'category' => 'Culture',
            'content'  => 'Despite two thousand years of the Great Commission, an estimated 3.2 billion people remain in unreached people groups — communities where there is no indigenous church capable of evangelizing without outside help.

The majority of unreached peoples live in what missiologists call the "10/40 Window" — a band stretching from West Africa through the Middle East and into East Asia. These regions are home to the world\'s largest Muslim, Hindu, and Buddhist populations.

Yet there is reason for hope. Technological advances in translation, digital media, and remote communication are opening doors that were previously closed. The global church is more diverse and more missionary-sending than ever before. Countries like South Korea, Nigeria, and Brazil are now major contributors to global missions.

The question for every local church is: What is our role in reaching the nations? This might mean sending missionaries, supporting translation work, praying for specific unreached groups, or welcoming international students and refugees in our own communities.

Jesus promised, "This gospel of the kingdom will be preached in the whole world as a testimony to all nations, and then the end will come" (Matthew 24:14). The task is not yet complete.',
        ),
        array(
            'title'    => 'The Suffering Servant: Tracing Isaiah 53 Through the New Testament',
            'category' => 'Scripture',
            'content'  => 'Isaiah 53 stands as one of the most remarkable prophecies in all of Scripture. Written approximately 700 years before the birth of Christ, it describes in stunning detail the suffering, death, and vindication of God\'s servant.

"He was despised and rejected by mankind, a man of suffering, and familiar with pain" (Isaiah 53:3). The early church immediately recognized Jesus in these words. Philip, when encountering the Ethiopian eunuch reading this very passage, "told him the good news about Jesus" (Acts 8:35).

What makes Isaiah 53 so theologically rich is its explanation of why the servant suffers: "He was pierced for our transgressions, he was crushed for our iniquities; the punishment that brought us peace was on him, and by his wounds we are healed" (Isaiah 53:5). This is substitutionary atonement — the innocent suffering in place of the guilty.

The New Testament writers returned to this passage again and again. Peter wrote, "He himself bore our sins in his body on the cross" (1 Peter 2:24), directly echoing Isaiah 53:12. The suffering servant motif becomes the interpretive key for understanding the cross.

For the modern reader, Isaiah 53 reminds us that the cross was not an accident but the fulfillment of God\'s eternal plan of redemption.',
        ),
        array(
            'title'    => 'Review: "The Cost of Discipleship" Revisited',
            'category' => 'Church History',
            'content'  => 'Dietrich Bonhoeffer\'s "The Cost of Discipleship," first published in 1937, remains one of the most challenging and convicting books in Christian literature. Written as Nazi ideology was sweeping through the German church, Bonhoeffer\'s call to costly grace feels remarkably relevant today.

His most famous distinction — between "cheap grace" and "costly grace" — strikes at the heart of comfortable Christianity. "Cheap grace is the preaching of forgiveness without requiring repentance, baptism without church discipline, communion without confession. Cheap grace is grace without discipleship, grace without the cross."

Costly grace, by contrast, "is the gospel which must be sought again and again, the gift which must be asked for, the door at which a man must knock." It is costly because it cost God the life of His Son, and it calls us to follow.

Bonhoeffer practiced what he preached. He returned to Germany from the safety of America, joined the resistance against Hitler, and was executed at Flossenbürg concentration camp in April 1945, just weeks before liberation.

Reading Bonhoeffer in 2026 forces uncomfortable questions: Where have we settled for cheap grace? Where does our faith cost us nothing? His witness challenges us to take seriously the words of Jesus: "Whoever wants to be my disciple must deny themselves and take up their cross and follow me" (Matthew 16:24).',
        ),
        array(
            'title'    => 'The Doctrine of Providence in Times of Uncertainty',
            'category' => 'Theology',
            'content'  => 'When the world feels chaotic and the future uncertain, the Christian doctrine of providence offers a profound anchor for the soul. Providence — the belief that God sustains, governs, and directs all things according to His wise and good purposes — is not a peripheral doctrine but central to the Christian worldview.

The Heidelberg Catechism beautifully defines providence as "the almighty and ever-present power of God by which He upholds, as with His hand, heaven and earth and all creatures, and so rules them that leaf and blade, rain and drought, fruitful and lean years, food and drink, health and sickness, prosperity and poverty — all things, in fact, come to us not by chance but by His fatherly hand."

This does not mean that everything that happens is good. The Bible is honest about evil, suffering, and injustice. But it does mean that nothing is outside of God\'s sovereign care and that He is working all things together for the good of those who love Him (Romans 8:28).

Joseph, after years of betrayal, slavery, and imprisonment, could say to his brothers: "You intended to harm me, but God intended it for good" (Genesis 50:20). This is the testimony of every believer who has walked through suffering and found God faithful on the other side.',
        ),
        array(
            'title'    => 'Rediscovering the Church Fathers',
            'category' => 'Church History',
            'content'  => 'For many Protestant Christians, church history begins with Martin Luther and the Reformation. But there are fifteen centuries of rich theological reflection between the apostles and the Reformers — and recovering this heritage can deepen our faith immeasurably.

The Church Fathers — theologians and leaders from the second through eighth centuries — wrestled with the same fundamental questions we face today. How do we understand the Trinity? What is the relationship between divine sovereignty and human freedom? How should the church relate to secular culture?

Augustine of Hippo, writing in the fifth century, produced works on grace, the will, the nature of evil, and the City of God that remain required reading in theology departments worldwide. His "Confessions" is perhaps the first true autobiography in Western literature and a timeless testimony of God\'s pursuing love.

Athanasius stood virtually alone against the Arian heresy, earning the nickname "Athanasius contra mundum" — Athanasius against the world. His defense of Christ\'s full divinity shaped the Nicene Creed that Christians still confess today.

Reading the Church Fathers reminds us that we are not the first generation to face theological controversy, cultural pressure, or internal division. We stand on the shoulders of giants who faithfully handed down the faith once delivered to the saints.',
        ),
        array(
            'title'    => 'Prayer as Resistance: Spiritual Disciplines for a Distracted Age',
            'category' => 'Discipleship',
            'content'  => 'We live in the most distracted era in human history. The average person checks their phone over 150 times per day. Notifications, algorithms, and infinite scrolling compete relentlessly for our attention. In this context, the ancient spiritual disciplines — prayer, meditation on Scripture, silence, solitude, and fasting — become acts of holy resistance.

Dallas Willard wrote, "Grace is not opposed to effort, it is opposed to earning." The spiritual disciplines are not ways to earn God\'s favor but ways to position ourselves to receive what He freely gives. They are, as Richard Foster described them, a "path of disciplined grace."

Begin with prayer. Not the rushed, perfunctory prayers we offer on autopilot, but the kind of attentive, unhurried communion with God that Jesus modeled when He withdrew to lonely places to pray. Even fifteen minutes of focused prayer can transform the texture of an entire day.

Add Scripture meditation — not speed-reading through a Bible plan, but slowly chewing on a single passage, asking the Holy Spirit to illuminate its meaning and application. The Psalmist delighted in meditating on God\'s law "day and night" (Psalm 1:2).

Consider practicing a weekly digital sabbath — twenty-four hours without screens. The silence may feel uncomfortable at first, but it creates space for the "still small voice" of God that Elijah heard on the mountain.',
        ),
    );

    $post_ids = array();
    $date_offset = 0;

    foreach ( $posts as $post_data ) {
        $cat_id = isset( $cat_ids[ $post_data['category'] ] ) ? $cat_ids[ $post_data['category'] ] : 0;

        $post_id = wp_insert_post( array(
            'post_title'    => $post_data['title'],
            'post_content'  => $post_data['content'],
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_category' => $cat_id ? array( $cat_id ) : array(),
            'post_date'     => date( 'Y-m-d H:i:s', strtotime( "-{$date_offset} days" ) ),
        ) );

        if ( ! is_wp_error( $post_id ) ) {
            $post_ids[] = $post_id;

            // Make the first post sticky
            if ( ! empty( $post_data['sticky'] ) ) {
                stick_post( $post_id );
            }
        }

        $date_offset += 2; // Space posts 2 days apart
    }

    // Mark as seeded so it doesn't run again
    update_option( 'evangelical_dummy_posts_seeded', true );

    // Show admin notice
    add_action( 'admin_notices', function() use ( $post_ids ) {
        $count = count( $post_ids );
        echo '<div class="notice notice-success is-dismissible">';
        echo '<p><strong>Evangelical:</strong> ' . $count . ' dummy posts and categories have been created successfully. You can now remove the seed line from functions.php and delete seed-dummy-posts.php.</p>';
        echo '</div>';
    } );
}
add_action( 'init', 'evangelical_seed_dummy_posts' );
