<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
require_login();
require_once __DIR__ . '/includes/config.php';

$fullName = (string)($_SESSION['full_name'] ?? 'Learner');
$firstName = explode(' ', trim($fullName))[0] ?: 'Learner';
$communityGroups = [
    [
        'title' => 'Youth Leadership, Voice & Partnerships',
        'description' => 'Stories of youth participation, recognition, and collaboration featuring Sydney Renner-Thomas.',
        'images' => [
            [
                'file' => 'Sydney Renner-Thomas with Minister of Youth Affairs 1.jpeg',
                'title' => 'Sydney Renner-Thomas with the Minister of Youth Affairs',
                'caption' => 'Sydney Renner-Thomas is pictured with the Minister of Youth Affairs. The moment reflects youth representation and public engagement.',
            ],
            [
                'file' => 'Sydney Renner-Thomas with Minister of Youth Affairs 2.jpeg',
                'title' => 'Youth Affairs meeting',
                'caption' => 'Another moment with Sydney Renner-Thomas and the Minister of Youth Affairs. It highlights the importance of young people being visible in public life.',
            ],
            [
                'file' => 'Sydney Renner-Thomas with Minister of Youth Affairs 3.jpeg',
                'image_class' => 'community-image-focus-top',
                'title' => 'Youth leadership in focus',
                'caption' => 'Sydney Renner-Thomas joins the Minister of Youth Affairs for a photograph. The image celebrates youth leadership and civic connection.',
            ],
            [
                'file' => 'Sydney Renner-Thomas EU 50 years paternship.jpeg',
                'title' => '50 years of EU partnership',
                'caption' => 'Sydney Renner-Thomas is featured at a 50-year European Union partnership milestone. The occasion recognizes long-standing cooperation.',
            ],
            [
                'file' => 'Sydney Renner-Thomas Youth Climate Action Acclerator Certificate .jpeg',
                'title' => 'Youth Climate Action Accelerator certificate',
                'caption' => 'Sydney Renner-Thomas marks recognition through the Youth Climate Action Accelerator. The certificate celebrates learning and commitment to climate action.',
            ],
            [
                'file' => 'Vote.jpeg',
                'title' => 'Vote and participate',
                'caption' => 'A reminder to take part in voting and civic life. Every voice matters in shaping community decisions.',
            ],
            [
                'file' => 'National Youth Summit.jpeg',
                'image_class' => 'community-image-focus-top',
                'title' => 'National Youth Summit',
                'caption' => 'Young people come together at the National Youth Summit. The gathering creates space to exchange ideas and strengthen youth leadership.',
            ],
            [
                'file' => 'Chairman Bob Jones Interview.jpeg',
                'title' => 'Interview with Chairman Bob Jones',
                'caption' => 'Chairman Bob Jones shares his perspective in an interview. Conversations like this connect community voices and experiences.',
            ],
        ],
    ],
    [
        'title' => 'Climate Action & Community Innovation',
        'description' => 'Local ideas for greener livelihoods, coastal care, and practical environmental action.',
        'images' => [
            [
                'file' => 'Waste to Fertilizers.jpeg',
                'title' => 'Turning waste into fertilizer',
                'caption' => 'Organic waste is presented as a resource for making fertilizer. The idea supports reuse and more sustainable growing.',
            ],
            [
                'file' => 'Sydney Renner-Thomas Briquette Project 1.jpeg',
                'title' => 'Sydney Renner-Thomas briquette project',
                'caption' => 'A project activity focused on producing briquettes. It explores a practical alternative use for locally available materials.',
            ],
            [
                'file' => 'Sydney Renner-Thomas Briquette Project 2.jpeg',
                'title' => 'Briquette project in action',
                'caption' => 'A second look at Sydney Renner-Thomas’s briquette project. The work showcases hands-on community innovation.',
            ],
            [
                'file' => 'Sydney Renner-Thomas Waste to Briquette Project 3.jpeg',
                'title' => 'Waste-to-briquette project',
                'caption' => 'This project connects waste reuse with briquette production. It highlights creative approaches to reducing discarded materials.',
            ],
            [
                'file' => 'Solar Dryer for fish and other product that also gerate eletricity.jpeg',
                'title' => 'Solar dryer and renewable energy',
                'caption' => 'A solar dryer designed for fish and other products is featured. The project also explores electricity generation using solar energy.',
            ],
            [
                'file' => 'Planting Trees 1.jpeg',
                'title' => 'Tree planting activity',
                'caption' => 'Community members take part in planting trees. Each planting helps build awareness of local environmental care.',
            ],
            [
                'file' => 'Planting Trees 2.jpeg',
                'title' => 'Growing greener communities',
                'caption' => 'Another view of the tree-planting activity. The effort brings people together around a greener shared environment.',
            ],
            [
                'file' => 'Planting mangroves at greybush.jpeg',
                'title' => 'Mangrove planting at Greybush',
                'caption' => 'Community members plant mangroves at Greybush. The activity supports care for coastal habitats and local ecosystems.',
            ],
            [
                'file' => 'Oister.jpeg',
                'title' => 'Oyster community activity',
                'caption' => 'An image from an oyster-related community activity. It highlights the role of coastal resources in local livelihoods.',
            ],
            [
                'file' => 'Bloomberg Project Lunching.jpeg',
                'title' => 'Bloomberg project launch',
                'caption' => 'A moment from the launch of the Bloomberg project. The occasion brings partners and community action together.',
            ],
        ],
    ],
];

$sampleEngagement = [
    'Sydney Renner-Thomas with Minister of Youth Affairs 1.jpeg' => ['likes' => 50, 'comments' => 10],
    'Sydney Renner-Thomas with Minister of Youth Affairs 2.jpeg' => ['likes' => 38, 'comments' => 7],
    'Sydney Renner-Thomas with Minister of Youth Affairs 3.jpeg' => ['likes' => 46, 'comments' => 9],
    'Sydney Renner-Thomas EU 50 years paternship.jpeg' => ['likes' => 61, 'comments' => 12],
    'Sydney Renner-Thomas Youth Climate Action Acclerator Certificate .jpeg' => ['likes' => 55, 'comments' => 8],
    'Vote.jpeg' => ['likes' => 34, 'comments' => 6],
    'National Youth Summit.jpeg' => ['likes' => 72, 'comments' => 14],
    'Chairman Bob Jones Interview.jpeg' => ['likes' => 29, 'comments' => 5],
    'Waste to Fertilizers.jpeg' => ['likes' => 44, 'comments' => 8],
    'Sydney Renner-Thomas Briquette Project 1.jpeg' => ['likes' => 41, 'comments' => 7],
    'Sydney Renner-Thomas Briquette Project 2.jpeg' => ['likes' => 36, 'comments' => 6],
    'Sydney Renner-Thomas Waste to Briquette Project 3.jpeg' => ['likes' => 33, 'comments' => 5],
    'Solar Dryer for fish and other product that also gerate eletricity.jpeg' => ['likes' => 48, 'comments' => 11],
    'Planting Trees 1.jpeg' => ['likes' => 52, 'comments' => 9],
    'Planting Trees 2.jpeg' => ['likes' => 57, 'comments' => 10],
    'Planting mangroves at greybush.jpeg' => ['likes' => 45, 'comments' => 8],
    'Oister.jpeg' => ['likes' => 31, 'comments' => 6],
    'Bloomberg Project Lunching.jpeg' => ['likes' => 40, 'comments' => 7],
];

$photoMap = [];
foreach ($communityGroups as $groupIndex => $group) {
    foreach ($group['images'] as $imageIndex => $image) {
        $photoMap[$groupIndex . '-' . $imageIndex] = $image['file'];
    }
}

$interactionError = '';
$userId = (int)$_SESSION['user_id'];
$postText = static function (string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
};
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['community_action'] ?? '';
    if (!verify_csrf()) {
        $interactionError = 'Your session has expired. Refresh the page and try again.';
    } elseif (!is_string($action)) {
        $interactionError = 'Choose a valid community action.';
    } else {
        $redirectAnchor = 'community-board';

        if ($action === 'discussion_post') {
            $title = $postText('title');
            $category = $_POST['category'] ?? '';
            $body = $postText('body');
            $validCategories = ['General', 'Learning', 'Projects', 'Career'];

            if ($title === '' || strlen($title) > 160) {
                $interactionError = 'Discussion titles must be between 1 and 160 characters.';
            } elseif (!is_string($category) || !in_array($category, $validCategories, true)) {
                $interactionError = 'Choose a valid discussion category.';
            } elseif ($body === '' || strlen($body) > 5000) {
                $interactionError = 'Discussion posts must be between 1 and 5,000 characters.';
            } else {
                $createDiscussion = $pdo->prepare(
                    'INSERT INTO community_discussions (user_id, title, category, body)
                     VALUES (:user_id, :title, :category, :body)'
                );
                $createDiscussion->execute([
                    'user_id' => $userId,
                    'title' => $title,
                    'category' => $category,
                    'body' => $body,
                ]);
                $redirectAnchor = 'discussion-' . $pdo->lastInsertId();
            }
        } elseif ($action === 'discussion_reply') {
            $discussionId = filter_var($_POST['discussion_id'] ?? null, FILTER_VALIDATE_INT);
            $body = $postText('body');
            if ($discussionId === false || $discussionId === null || $discussionId < 1) {
                $interactionError = 'That discussion could not be found.';
            } elseif ($body === '' || strlen($body) > 1500) {
                $interactionError = 'Replies must be between 1 and 1,500 characters.';
            } else {
                $findDiscussion = $pdo->prepare(
                    'SELECT 1 FROM community_discussions WHERE id = :discussion_id'
                );
                $findDiscussion->execute(['discussion_id' => $discussionId]);
                if (!$findDiscussion->fetchColumn()) {
                    $interactionError = 'That discussion could not be found.';
                } else {
                    $reply = $pdo->prepare(
                        'INSERT INTO community_discussion_replies (discussion_id, user_id, body)
                         VALUES (:discussion_id, :user_id, :body)'
                    );
                    $reply->execute([
                        'discussion_id' => $discussionId,
                        'user_id' => $userId,
                        'body' => $body,
                    ]);
                    $redirectAnchor = 'discussion-' . $discussionId;
                }
            }
        } elseif ($action === 'mentor_profile') {
            $expertise = $postText('expertise');
            $bio = $postText('bio');
            $availability = $postText('availability');
            if ($expertise === '' || strlen($expertise) > 160) {
                $interactionError = 'Enter your area of expertise (up to 160 characters).';
            } elseif ($bio === '' || strlen($bio) > 700) {
                $interactionError = 'Write a short introduction (up to 700 characters).';
            } elseif ($availability === '' || strlen($availability) > 160) {
                $interactionError = 'Enter your availability (up to 160 characters).';
            } else {
                $saveMentor = $pdo->prepare(
                    'INSERT INTO community_mentors (user_id, expertise, bio, availability, is_active)
                     VALUES (:user_id, :expertise, :bio, :availability, 1)
                     ON DUPLICATE KEY UPDATE expertise = VALUES(expertise),
                         bio = VALUES(bio), availability = VALUES(availability), is_active = 1'
                );
                $saveMentor->execute([
                    'user_id' => $userId,
                    'expertise' => $expertise,
                    'bio' => $bio,
                    'availability' => $availability,
                ]);
                $redirectAnchor = 'mentorship';
            }
        } elseif ($action === 'mentor_pause' || $action === 'mentor_resume') {
            $setActive = $pdo->prepare(
                'UPDATE community_mentors SET is_active = :is_active WHERE user_id = :user_id'
            );
            $setActive->execute([
                'is_active' => $action === 'mentor_resume' ? 1 : 0,
                'user_id' => $userId,
            ]);
            $redirectAnchor = 'mentorship';
        } elseif ($action === 'mentorship_request') {
            $mentorId = filter_var($_POST['mentor_id'] ?? null, FILTER_VALIDATE_INT);
            $message = $postText('message');
            if ($mentorId === false || $mentorId === null || $mentorId < 1 || $mentorId === $userId) {
                $interactionError = 'Choose a valid mentor.';
            } elseif ($message === '' || strlen($message) > 1000) {
                $interactionError = 'Mentorship requests must include a message (up to 1,000 characters).';
            } else {
                $findMentor = $pdo->prepare(
                    'SELECT 1 FROM community_mentors WHERE user_id = :mentor_id AND is_active = 1'
                );
                $findMentor->execute(['mentor_id' => $mentorId]);
                if (!$findMentor->fetchColumn()) {
                    $interactionError = 'That mentor is no longer available.';
                } else {
                    $findRequest = $pdo->prepare(
                        'SELECT id, status FROM community_mentorship_requests
                         WHERE mentor_id = :mentor_id AND requester_id = :requester_id'
                    );
                    $findRequest->execute(['mentor_id' => $mentorId, 'requester_id' => $userId]);
                    $existingRequest = $findRequest->fetch();
                    if ($existingRequest && $existingRequest['status'] !== 'declined') {
                        $interactionError = 'You already have an active or accepted request with this mentor.';
                    } elseif ($existingRequest) {
                        $retryRequest = $pdo->prepare(
                            "UPDATE community_mentorship_requests SET message = :message, status = 'pending'
                             WHERE id = :id"
                        );
                        $retryRequest->execute(['message' => $message, 'id' => $existingRequest['id']]);
                    } else {
                        $newRequest = $pdo->prepare(
                            'INSERT INTO community_mentorship_requests (mentor_id, requester_id, message)
                             VALUES (:mentor_id, :requester_id, :message)'
                        );
                        $newRequest->execute([
                            'mentor_id' => $mentorId,
                            'requester_id' => $userId,
                            'message' => $message,
                        ]);
                    }
                }
            }
            $redirectAnchor = 'mentorship';
        } elseif ($action === 'mentorship_decision') {
            $requestId = filter_var($_POST['request_id'] ?? null, FILTER_VALIDATE_INT);
            $decision = $_POST['decision'] ?? '';
            if ($requestId === false || $requestId === null || $requestId < 1 || !in_array($decision, ['accepted', 'declined'], true)) {
                $interactionError = 'Choose a valid mentorship request decision.';
            } else {
                $updateRequest = $pdo->prepare(
                    'UPDATE community_mentorship_requests SET status = :status
                     WHERE id = :id AND mentor_id = :mentor_id AND status = \'pending\''
                );
                $updateRequest->execute([
                    'status' => $decision,
                    'id' => $requestId,
                    'mentor_id' => $userId,
                ]);
                if ($updateRequest->rowCount() !== 1) {
                    $interactionError = 'That pending mentorship request could not be updated.';
                }
            }
            $redirectAnchor = 'mentorship';
        } elseif ($action === 'like' || $action === 'comment') {
            $photoId = $_POST['photo_id'] ?? '';
            if (!is_string($photoId) || !isset($photoMap[$photoId])) {
                $interactionError = 'That community image could not be found.';
            } else {
                $imageFile = $photoMap[$photoId];
                $redirectAnchor = 'community-photo-' . $photoId;
                if ($action === 'like') {
                    $findLike = $pdo->prepare(
                        'SELECT 1 FROM community_gallery_likes WHERE image_key = :image_key AND user_id = :user_id'
                    );
                    $findLike->execute(['image_key' => $imageFile, 'user_id' => $userId]);

                    if ($findLike->fetchColumn()) {
                        $removeLike = $pdo->prepare(
                            'DELETE FROM community_gallery_likes WHERE image_key = :image_key AND user_id = :user_id'
                        );
                        $removeLike->execute(['image_key' => $imageFile, 'user_id' => $userId]);
                    } else {
                        $addLike = $pdo->prepare(
                            'INSERT INTO community_gallery_likes (image_key, user_id) VALUES (:image_key, :user_id)'
                        );
                        $addLike->execute(['image_key' => $imageFile, 'user_id' => $userId]);
                    }
                } else {
                    $comment = $_POST['comment'] ?? '';
                    if (!is_string($comment)) {
                        $interactionError = 'Enter a valid comment.';
                    } else {
                        $comment = trim($comment);
                        if ($comment === '') {
                            $interactionError = 'Write a comment before posting.';
                        } elseif (strlen($comment) > 1000) {
                            $interactionError = 'Comments must be 1,000 characters or fewer.';
                        } else {
                            $addComment = $pdo->prepare(
                                'INSERT INTO community_gallery_comments (image_key, user_id, comment_text) VALUES (:image_key, :user_id, :comment_text)'
                            );
                            $addComment->execute([
                                'image_key' => $imageFile,
                                'user_id' => $userId,
                                'comment_text' => $comment,
                            ]);
                        }
                    }
                }
            }
        } else {
            $interactionError = 'Choose a valid community action.';
        }

        if ($interactionError === '') {
            header('Location: ' . rawurlencode(basename(__FILE__)) . '#' . $redirectAnchor);
            exit;
        }
    }
}

$discussionRows = $pdo->query(
    'SELECT discussions.id, discussions.user_id, discussions.title, discussions.category,
            discussions.body, discussions.created_at, users.full_name,
            COUNT(replies.id) AS reply_count
     FROM community_discussions AS discussions
     INNER JOIN users ON users.id = discussions.user_id
     LEFT JOIN community_discussion_replies AS replies ON replies.discussion_id = discussions.id
     GROUP BY discussions.id, discussions.user_id, discussions.title, discussions.category,
              discussions.body, discussions.created_at, users.full_name
     ORDER BY discussions.created_at DESC'
)->fetchAll();

$repliesByDiscussion = [];
$replyQuery = $pdo->query(
    'SELECT replies.discussion_id, replies.body, replies.created_at, users.full_name
     FROM community_discussion_replies AS replies
     INNER JOIN users ON users.id = replies.user_id
     ORDER BY replies.created_at, replies.id'
);
foreach ($replyQuery->fetchAll() as $replyRow) {
    $repliesByDiscussion[$replyRow['discussion_id']][] = $replyRow;
}

$mentorQuery = $pdo->prepare(
    'SELECT mentors.user_id, mentors.expertise, mentors.bio, mentors.availability,
            users.full_name
     FROM community_mentors AS mentors
     INNER JOIN users ON users.id = mentors.user_id
     WHERE mentors.is_active = 1 AND mentors.user_id <> :user_id
     ORDER BY mentors.updated_at DESC'
);
$mentorQuery->execute(['user_id' => (int)$_SESSION['user_id']]);
$availableMentors = $mentorQuery->fetchAll();

$ownMentorQuery = $pdo->prepare(
    'SELECT expertise, bio, availability, is_active
     FROM community_mentors WHERE user_id = :user_id'
);
$ownMentorQuery->execute(['user_id' => (int)$_SESSION['user_id']]);
$ownMentorProfile = $ownMentorQuery->fetch() ?: null;

$mentorshipRequestQuery = $pdo->prepare(
    'SELECT requests.id, requests.mentor_id, requests.requester_id, requests.message,
            requests.status, requests.created_at, mentor_users.full_name AS mentor_name,
            mentor_users.email AS mentor_email, requester_users.full_name AS requester_name,
            requester_users.email AS requester_email
     FROM community_mentorship_requests AS requests
     INNER JOIN users AS mentor_users ON mentor_users.id = requests.mentor_id
     INNER JOIN users AS requester_users ON requester_users.id = requests.requester_id
     WHERE requests.mentor_id = :mentor_id OR requests.requester_id = :requester_id
     ORDER BY requests.created_at DESC'
);
$mentorshipRequestQuery->execute([
    'mentor_id' => (int)$_SESSION['user_id'],
    'requester_id' => (int)$_SESSION['user_id'],
]);
$mentorshipRequests = $mentorshipRequestQuery->fetchAll();
$myMentorshipStatuses = [];
foreach ($mentorshipRequests as $mentorshipRequest) {
    if ((int)$mentorshipRequest['requester_id'] === (int)$_SESSION['user_id']) {
        $myMentorshipStatuses[(int)$mentorshipRequest['mentor_id']] = $mentorshipRequest['status'];
    }
}

$likeCounts = [];
$likeQuery = $pdo->query(
    'SELECT image_key, COUNT(*) AS like_count FROM community_gallery_likes GROUP BY image_key'
);
foreach ($likeQuery->fetchAll() as $likeRow) {
    $likeCounts[$likeRow['image_key']] = (int)$likeRow['like_count'];
}

$likedImages = [];
$userLikes = $pdo->prepare(
    'SELECT image_key FROM community_gallery_likes WHERE user_id = :user_id'
);
$userLikes->execute(['user_id' => (int)$_SESSION['user_id']]);
foreach ($userLikes->fetchAll() as $likeRow) {
    $likedImages[$likeRow['image_key']] = true;
}

$commentsByImage = [];
$commentQuery = $pdo->query(
    'SELECT comments.image_key, comments.comment_text, comments.created_at, users.full_name
     FROM community_gallery_comments AS comments
     INNER JOIN users ON users.id = comments.user_id
     ORDER BY comments.created_at, comments.id'
);
foreach ($commentQuery->fetchAll() as $commentRow) {
    $commentsByImage[$commentRow['image_key']][] = $commentRow;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Community Engagement | Plan International Sierra Leone</title>
    <link rel="stylesheet" href="style.css?v=20261130-community-board">
</head>
<body class="dashboard-page feature-page">
<aside class="dashboard-sidebar">
    <a class="dashboard-brand" href="dashboard.php"><img class="dashboard-brand-mark" src="images/Plan_Logo.jpeg" alt="Plan International"><span>Plan International<small>Sierra Leone</small></span></a>
    <?php require __DIR__ . '/includes/dashboard-navigation.php'; ?>
    <div class="dashboard-user"><span class="dashboard-avatar"><?= e(strtoupper(substr($firstName, 0, 1))) ?></span><div><strong><?= e($fullName) ?></strong><small>Member</small></div><a href="logout.php">↪</a></div>
</aside>
<main class="feature-main">
    <header class="feature-header"><div><p class="dashboard-kicker">MEMBER COMMUNITY</p><h1>Community Engagement</h1></div><a class="logout-button" href="dashboard.php">Dashboard</a></header>
    <?php if ($interactionError !== ''): ?>
    <div class="form-message error" role="alert"><?= e($interactionError) ?></div>
    <?php endif; ?>
    <section class="feature-card community-board-section" id="community-board">
        <div class="community-section-heading">
            <div><p class="dashboard-kicker">ASK · SHARE · COLLABORATE</p><h2>Community Discussion Board</h2></div>
            <span class="community-count"><?= count($discussionRows) ?> discussions</span>
        </div>
        <form class="community-discussion-form" method="post" action="#community-board">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="community_action" value="discussion_post">
            <h3>Start a discussion</h3>
            <div class="community-form-row">
                <label>Discussion title
                    <input type="text" name="title" maxlength="160" placeholder="What would you like to discuss?" required>
                </label>
                <label>Topic
                    <select name="category" required>
                        <option value="General">General</option>
                        <option value="Learning">Learning</option>
                        <option value="Projects">Projects</option>
                        <option value="Career">Career</option>
                    </select>
                </label>
            </div>
            <label>Your message
                <textarea name="body" rows="4" maxlength="5000" placeholder="Share a question, idea, or experience with the community..." required></textarea>
            </label>
            <button class="community-primary-button" type="submit">Post discussion</button>
        </form>
        <div class="community-discussion-list">
            <?php if ($discussionRows === []): ?>
            <p class="community-empty-state">No discussions yet. Start the first conversation with the community.</p>
            <?php endif; ?>
            <?php foreach ($discussionRows as $discussion): ?>
            <article class="community-discussion" id="discussion-<?= (int)$discussion['id'] ?>">
                <div class="community-discussion-meta">
                    <span class="community-topic"><?= e($discussion['category']) ?></span>
                    <small>Started by <?= e($discussion['full_name']) ?> · <?= e(date('M j, Y g:i a', strtotime($discussion['created_at']))) ?></small>
                </div>
                <h3><?= e($discussion['title']) ?></h3>
                <p class="community-discussion-body"><?= nl2br(e($discussion['body'])) ?></p>
                <details class="community-replies">
                    <summary><?= (int)$discussion['reply_count'] ?> <?= (int)$discussion['reply_count'] === 1 ? 'reply' : 'replies' ?> · Join the conversation</summary>
                    <?php foreach ($repliesByDiscussion[$discussion['id']] ?? [] as $reply): ?>
                    <div class="community-reply">
                        <strong><?= e($reply['full_name']) ?></strong>
                        <small><?= e(date('M j, Y g:i a', strtotime($reply['created_at']))) ?></small>
                        <p><?= nl2br(e($reply['body'])) ?></p>
                    </div>
                    <?php endforeach; ?>
                    <form class="community-reply-form" method="post" action="#discussion-<?= (int)$discussion['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="community_action" value="discussion_reply">
                        <input type="hidden" name="discussion_id" value="<?= (int)$discussion['id'] ?>">
                        <label class="sr-only" for="reply-<?= (int)$discussion['id'] ?>">Reply to <?= e($discussion['title']) ?></label>
                        <textarea id="reply-<?= (int)$discussion['id'] ?>" name="body" rows="2" maxlength="1500" placeholder="Write a helpful reply..." required></textarea>
                        <button class="community-primary-button" type="submit">Reply</button>
                    </form>
                </details>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="feature-card community-mentorship-section" id="mentorship">
        <div class="community-section-heading">
            <div><p class="dashboard-kicker">LEARN TOGETHER</p><h2>Mentorship Connections</h2></div>
        </div>
        <p class="community-section-intro">Experienced members can share their skills, and new members can request one-to-one guidance.</p>
        <div class="community-mentorship-layout">
            <div class="community-mentor-enrollment">
                <h3><?= $ownMentorProfile ? 'Your mentor profile' : 'Become a mentor' ?></h3>
                <p>Tell members what you can help with. Your profile will appear in the mentor directory.</p>
                <form class="community-mentor-form" method="post" action="#mentorship">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="community_action" value="mentor_profile">
                    <label>Area of expertise
                        <input type="text" name="expertise" maxlength="160" value="<?= e((string)($ownMentorProfile['expertise'] ?? '')) ?>" placeholder="e.g. Web development, design, project planning" required>
                    </label>
                    <label>Short introduction
                        <textarea name="bio" rows="3" maxlength="700" placeholder="Describe your experience and how you can support someone..." required><?= e((string)($ownMentorProfile['bio'] ?? '')) ?></textarea>
                    </label>
                    <label>Availability
                        <input type="text" name="availability" maxlength="160" value="<?= e((string)($ownMentorProfile['availability'] ?? '')) ?>" placeholder="e.g. One hour each week" required>
                    </label>
                    <button class="community-primary-button" type="submit"><?= $ownMentorProfile ? 'Update mentor profile' : 'Join mentor directory' ?></button>
                </form>
                <?php if ($ownMentorProfile): ?>
                <article class="community-mentor-profile-preview">
                    <p class="dashboard-kicker">YOUR LISTED PROFILE</p>
                    <h4><?= e($fullName) ?></h4>
                    <strong><?= e($ownMentorProfile['expertise']) ?></strong>
                    <p><?= e($ownMentorProfile['bio']) ?></p>
                    <span>Availability: <?= e($ownMentorProfile['availability']) ?></span>
                </article>
                <?php endif; ?>
                <?php if ($ownMentorProfile): ?>
                <form class="community-mentor-toggle" method="post" action="#mentorship">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="community_action" value="<?= (int)$ownMentorProfile['is_active'] === 1 ? 'mentor_pause' : 'mentor_resume' ?>">
                    <span><?= (int)$ownMentorProfile['is_active'] === 1 ? 'Your profile is listed' : 'Your profile is hidden' ?></span>
                    <button type="submit"><?= (int)$ownMentorProfile['is_active'] === 1 ? 'Pause listing' : 'Resume listing' ?></button>
                </form>
                <?php endif; ?>
            </div>

            <div class="community-mentor-directory">
                <h3>Find a mentor</h3>
                <?php if ($availableMentors !== []): ?>
                <label class="community-mentor-search">Search mentors
                    <input type="search" data-mentor-search placeholder="Search by name, expertise, or availability" autocomplete="off">
                </label>
                <p class="community-empty-state" data-mentor-search-empty hidden>No mentors match your search.</p>
                <?php endif; ?>
                <?php if ($availableMentors === []): ?>
                <p class="community-empty-state">There are no mentor profiles available yet. If you have experience to share, add your profile here.</p>
                <?php endif; ?>
                <?php foreach ($availableMentors as $mentor): ?>
                <?php $mentorStatus = $myMentorshipStatuses[(int)$mentor['user_id']] ?? null; ?>
                <article class="community-mentor-card">
                    <div class="community-mentor-card-heading">
                        <div><h4><?= e($mentor['full_name']) ?></h4><span><?= e($mentor['expertise']) ?></span></div>
                        <span class="community-mentor-availability"><?= e($mentor['availability']) ?></span>
                    </div>
                    <p><?= e($mentor['bio']) ?></p>
                    <?php if ($mentorStatus === 'pending' || $mentorStatus === 'accepted'): ?>
                    <span class="community-request-status <?= e($mentorStatus) ?>">Request <?= e($mentorStatus) ?></span>
                    <?php else: ?>
                    <form class="community-mentor-request-form" method="post" action="#mentorship">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="community_action" value="mentorship_request">
                        <input type="hidden" name="mentor_id" value="<?= (int)$mentor['user_id'] ?>">
                        <label class="sr-only" for="mentor-message-<?= (int)$mentor['user_id'] ?>">Message to <?= e($mentor['full_name']) ?></label>
                        <textarea id="mentor-message-<?= (int)$mentor['user_id'] ?>" name="message" rows="2" maxlength="1000" placeholder="What would you like guidance with?" required></textarea>
                        <button class="community-primary-button" type="submit"><?= $mentorStatus === 'declined' ? 'Request again' : 'Request mentorship' ?></button>
                    </form>
                    <?php endif; ?>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
            $relevantMentorshipRequests = array_filter(
                $mentorshipRequests,
                static function (array $request) use ($userId): bool {
                    return (int)$request['mentor_id'] === $userId
                        || (int)$request['requester_id'] === $userId;
                }
            );
        ?>
        <?php if ($relevantMentorshipRequests !== []): ?>
        <div class="community-mentorship-requests">
            <h3>Your mentorship requests</h3>
            <?php foreach ($relevantMentorshipRequests as $request): ?>
            <?php $isMentor = (int)$request['mentor_id'] === $userId; ?>
            <article class="community-mentorship-request">
                <div>
                    <strong><?= $isMentor ? 'Request from ' . e($request['requester_name']) : 'Request to ' . e($request['mentor_name']) ?></strong>
                    <p><?= e($request['message']) ?></p>
                    <span class="community-request-status <?= e($request['status']) ?>"><?= e(ucfirst($request['status'])) ?></span>
                    <?php if ($request['status'] === 'accepted'): ?>
                    <small class="community-contact">Connected · Email: <?= e($isMentor ? $request['requester_email'] : $request['mentor_email']) ?></small>
                    <?php endif; ?>
                </div>
                <?php if ($isMentor && $request['status'] === 'pending'): ?>
                <form class="community-request-actions" method="post" action="#mentorship">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="community_action" value="mentorship_decision">
                    <input type="hidden" name="request_id" value="<?= (int)$request['id'] ?>">
                    <button type="submit" name="decision" value="accepted">Accept</button>
                    <button type="submit" name="decision" value="declined">Decline</button>
                </form>
                <?php endif; ?>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
    <section class="feature-card community-gallery-section">
        <h2>Community Stories &amp; Projects</h2>
        <p class="community-gallery-intro">Explore youth leadership, community partnerships, and local ideas for climate action and sustainable livelihoods.</p>
        <p class="community-gallery-intro community-sample-note">Sample engagement figures are shown as starting counts; member likes and comments are tracked separately.</p>
        <?php foreach ($communityGroups as $groupIndex => $group): ?>
        <section class="community-gallery-group">
            <header>
                <h3><?= e($group['title']) ?></h3>
                <p><?= e($group['description']) ?></p>
            </header>
            <div class="community-gallery-grid">
                <?php foreach ($group['images'] as $imageIndex => $image): ?>
                <?php
                    $photoId = $groupIndex . '-' . $imageIndex;
                    $photoAnchor = 'community-photo-' . $photoId;
                    $photoUrl = 'images_2/' . $image['file'];
                    $photoComments = $commentsByImage[$image['file']] ?? [];
                    $photoLiked = isset($likedImages[$image['file']]);
                    $sampleStats = $sampleEngagement[$image['file']] ?? ['likes' => 0, 'comments' => 0];
                    $totalLikes = $sampleStats['likes'] + (int)($likeCounts[$image['file']] ?? 0);
                ?>
                <figure class="community-gallery-card" id="<?= e($photoAnchor) ?>">
                    <button class="community-image-open" type="button" aria-label="View larger image: <?= e($image['title']) ?>" data-image-src="<?= e($photoUrl) ?>" data-image-title="<?= e($image['title']) ?>">
                        <img class="community-gallery-image <?= e($image['image_class'] ?? '') ?>" src="<?= e($photoUrl) ?>" alt="" loading="lazy">
                    </button>
                    <figcaption>
                        <h4><?= e($image['title']) ?></h4>
                        <p><?= e($image['caption']) ?></p>
                        <form class="community-like-form" method="post" action="#<?= e($photoAnchor) ?>">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="photo_id" value="<?= e($photoId) ?>">
                            <input type="hidden" name="community_action" value="like">
                            <button class="community-like-button<?= $photoLiked ? ' is-liked' : '' ?>" type="submit" aria-pressed="<?= $photoLiked ? 'true' : 'false' ?>">
                                <?= $photoLiked ? 'Liked' : 'Like' ?> · <?= $totalLikes ?>
                            </button>
                        </form>
                        <details class="community-comments" <?= $photoComments !== [] ? 'open' : '' ?>>
                            <summary>Comments (<?= (int)$sampleStats['comments'] ?> sample · <?= count($photoComments) ?> member)</summary>
                            <?php foreach ($photoComments as $commentRow): ?>
                            <p class="community-comment"><strong><?= e($commentRow['full_name']) ?></strong><?= e($commentRow['comment_text']) ?></p>
                            <?php endforeach; ?>
                            <form class="community-comment-form" method="post" action="#<?= e($photoAnchor) ?>">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="photo_id" value="<?= e($photoId) ?>">
                                <input type="hidden" name="community_action" value="comment">
                                <label class="sr-only" for="comment-<?= e($photoId) ?>">Write a comment on <?= e($image['title']) ?></label>
                                <textarea id="comment-<?= e($photoId) ?>" name="comment" maxlength="1000" rows="2" placeholder="Write a comment..." required></textarea>
                                <button class="community-comment-submit" type="submit">Comment</button>
                            </form>
                        </details>
                    </figcaption>
                </figure>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endforeach; ?>
    </section>
</main>
<dialog class="community-image-dialog" id="community-image-dialog" aria-label="Image preview">
    <button class="community-image-close" type="button" aria-label="Close image preview">Close</button>
    <img id="community-image-dialog-image" src="" alt="">
    <p id="community-image-dialog-title"></p>
</dialog>
<script>
    const imageDialog = document.getElementById('community-image-dialog');
    const dialogImage = document.getElementById('community-image-dialog-image');
    const dialogTitle = document.getElementById('community-image-dialog-title');

    document.querySelectorAll('.community-image-open').forEach((button) => {
        button.addEventListener('click', () => {
            dialogImage.src = button.dataset.imageSrc;
            dialogImage.alt = button.dataset.imageTitle;
            dialogTitle.textContent = button.dataset.imageTitle;
            imageDialog.showModal();
        });
    });

    document.querySelector('.community-image-close').addEventListener('click', () => imageDialog.close());
    imageDialog.addEventListener('click', (event) => {
        if (event.target === imageDialog) {
            imageDialog.close();
        }
    });

    const mentorSearch = document.querySelector('[data-mentor-search]');
    const mentorSearchEmpty = document.querySelector('[data-mentor-search-empty]');
    if (mentorSearch && mentorSearchEmpty) {
        const mentorCards = Array.from(document.querySelectorAll('.community-mentor-card'));
        mentorSearch.addEventListener('input', () => {
            const query = mentorSearch.value.trim().toLowerCase();
            let visibleCount = 0;
            mentorCards.forEach((card) => {
                const matches = card.textContent.toLowerCase().includes(query);
                card.hidden = !matches;
                if (matches) {
                    visibleCount++;
                }
            });
            mentorSearchEmpty.hidden = query === '' || visibleCount > 0;
        });
    }
</script>
<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>
</body>
</html>
