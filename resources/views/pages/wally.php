<?php
    $title = 'Gallery Wall Planner – Free Layout Generator | Wally';
    $description = 'Plan your gallery wall on a photo of your own wall. Add your pictures, pick frame sizes and browse layouts that fit, with hanging heights in cm. Free, no sign-up.';
    $ogImage = 'https://denniskoch.dev/assets/images/wally-og.webp';
    $head = <<<'HTML'
        <meta property="og:title" content="Wally – Gallery Wall Planner">
        <meta property="og:description" content="Plan your gallery wall on a photo of your own wall. Free, runs in your browser.">
        <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "WebApplication",
                "name": "Wally",
                "alternateName": "Wally Gallery Wall Planner",
                "url": "https://denniskoch.dev/wally/",
                "description": "Gallery wall planner and layout generator that works on a photo of your own wall.",
                "applicationCategory": "DesignApplication",
                "operatingSystem": "Any (web browser)",
                "browserRequirements": "Requires a modern browser",
                "image": "https://denniskoch.dev/assets/images/wally.webp",
                "offers": { "@type": "Offer", "price": "0", "priceCurrency": "EUR" },
                "author": { "@type": "Person", "name": "Dennis Koch", "url": "https://denniskoch.dev" }
            }
        </script>
    HTML;
?>

<?php include __DIR__.'/../partials/header.php'; ?>

    <div class="wrapper">
        <section class="section project-hero">
            <div class="project-hero__content text-wrap">
                <h1>Gallery Wall Planner</h1>

                <p>
                    Wally is a free gallery wall layout generator. Take a photo of your wall, add the pictures you want to hang
                    and browse layouts that fit the free space. Every layout shows how big the group is and how high to hang it,
                    and the hanging plan tells you where each nail goes.
                </p>

                <p>No sign-up. Your photos never leave your browser.</p>

                <a href="/apps/wally/" class="button">Open the planner</a>
            </div>

            <div class="project-hero__media">
                <img src="/assets/images/wally.webp" width="1600" height="1000" alt="Wally showing six framed pictures drawn in perspective on a photo of a bedroom wall, with the group size and the distance to the floor in cm">
            </div>
        </section>

        <section class="section text-wrap">
            <h2>How to plan a gallery wall with Wally</h2>

            <ol>
                <li><strong>Add a photo of your wall.</strong> Straight on works best, but a wall photographed at an angle works too: Wally draws the pictures in perspective. Furniture in front of the wall is fine, you can mark it so pictures don't end up behind the sofa, and pictures that already hang can stay where they are.</li>
                <li><strong>Set the scale.</strong> Mark the corners of the wall, a door or anything else you have measured and enter its size in cm.</li>
                <li><strong>Add your pictures.</strong> Drop in the image files and choose a frame size, orientation and mat for each one.</li>
                <li><strong>Browse the layouts.</strong> Wally arranges your pictures as a salon hanging, in columns, in one or two rows or as a loose natural gallery. Use the arrow keys to flip through them, press P to bookmark the ones you like and drag single frames to fine-tune them.</li>
                <li><strong>Hang them.</strong> The hanging plan numbers every nail and tells you how far it sits from a center line and how high above the floor. Print it and take it to the wall, or share the layout as an image.</li>
            </ol>
        </section>

        <section class="section text-wrap">
            <h2>Questions</h2>

            <h3>How high should a gallery wall hang?</h3>
            <p>
                A common rule is to put the center of the group at eye level, around 145 cm (57 inches) from the floor.
                Wally shows that line on your wall. Above a sofa or sideboard, leave about 20 to 25 cm between the furniture and the lowest frame.
            </p>

            <h3>How much space should be between the frames?</h3>
            <p>
                Around 5 cm (2 inches) works for most walls. Wally uses 5 cm by default and you can change it under “Frames and display”.
            </p>

            <h3>Are my photos uploaded?</h3>
            <p>
                No. Wally runs entirely in your browser and stores your walls and pictures there. Use “Manage your data” to save them as a zip file
                or move them to another computer.
            </p>

            <h3>Does it work on my phone?</h3>
            <p>Yes. On a phone the pictures open from the menu, and you can take the wall photo with the camera. Dragging frames around is more comfortable on a bigger screen. Wally can also be installed as an app and works offline.</p>

            <p><a href="/apps/wally/" class="button">Open the planner</a></p>
        </section>
    </div>

<?php include __DIR__.'/../partials/footer.php'; ?>
