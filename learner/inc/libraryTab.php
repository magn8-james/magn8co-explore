<div class="row">
    <h3 class="mt-2 articleTitle">Articles</h3>
    <div class="row toolBar ml-0 mr-0">
        <a href="create-article.php" class="mr-4"><button type="button" class="btn btn-md btn-info btn-hub">Create Article</button></a>
    </div>
    <div class="articleList">
        <?php 
            foreach($articles as $article)
            {
                $category = $scdb->get_row("SELECT name FROM supportCategories WHERE ID = " . $article->categoryID . ";")->name;
                $client = $scdb->get_row("SELECT name FROM supportClients WHERE ID = " . $article->clientID . ";")->name;
                $shortDesc = substr(strip_tags($article->content), 0, 100);
                $shortDesc = strlen(strip_tags($article->content)) != strlen($shortDesc) ? $shortDesc . "..." : $shortDesc;
        ?>
            <a href="view-article.php?id=<?php echo $article->ID; ?>" class="row portalCard article">
                <div class="pcTitle">
                    <span class="hubAbbr"><?php echo $category; ?></span> - <?php echo $article->title; ?>
                </div>
                <div class="pcTasks"><?php echo $shortDesc; ?></div>
                <div class="pcTasks pcRight"><?php echo $createdAt; ?></div>
            </a>
        <?php 
            }
        ?>
    </div>
</div>