<?
    /** New Year Landing */
    //include 'landings/new_year.php';
?>
<?
    /** Joining meetup */
    // include 'landings/meetup.php';
    // include 'landings/masterclass.php';
?>
<div class="index-page">
    <div class="center_side">


        <?
            /**
            * Contests promotion
            */
            /*
            <div class="contest_alert">
                <a href="/contest/2">конкурс на создание ui kit »</a>
                <div class="line"></div>
            </div>
            */
        ?>



        <div class="codex-logo"></div>
        <p>
            <?=
                    _('CodeX is a team of passionate engineers and designers, unifying students, graduates, and other young specialists around the world interested in making high-quality open-source products and getting a priceless experience of making full-valued products on a global market.');
            ?>
        </p>
        <p><?= _('Our goal is to make a team with fire in the eyes and idealistic tempers.') ?></p>

        <?
            /** Join block */
            /* include 'join.php'; */
        ?>

        <?
            /** News list */
            /* include 'news.php'; */
        ?>

        <?
            /** Best developers block */
            include 'developers.php';
        ?>

        <?
            /** Articles section */
            include 'articles.php';
        ?>

        <?
            /** Projects section */
            include 'products.php';
        ?>

        <?
            /** Projects section */
            include 'follow.php';
        ?>

        <?
            /** Thanks */
            /* include 'thanks.php'; */
        ?>

    </div>
</div>
