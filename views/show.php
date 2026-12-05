<?php
// One capsule. Variables: $capsule, $isOwner
$id = (int) $capsule['id'];
$hasFile = $capsule['file_path'] !== null;
?>
<div class="narrow">
<?php if ($isOwner): ?>
  <a class="back-link" href="/">
    <?= icon('arrow-left') ?>
    Back to my capsules
  </a>
<?php else: ?>
  <a class="back-link" href="/wall">
    <?= icon('arrow-left') ?>
    Back to the wall
  </a>
<?php endif; ?>

<?php if (!capsule_is_opened($capsule)): ?>
  <div class="card sealed-view">
    <div class="seal">
      <?= icon('lock') ?>
    </div>
    <h1><?= e($capsule['title']) ?></h1>
    <p class="subtitle">This capsule is sealed until <?= time_tag($capsule['open_at']) ?>.</p>
    <p class="countdown"><?= e(countdown($capsule['open_at'])) ?></p>
<?php if ($isOwner): ?>
    <div class="actions center">
      <?= render_template('partials/delete-form', ['id' => $id]) ?>
    </div>
<?php endif; ?>
  </div>
<?php else: ?>
  <article class="card">
    <span class="badge badge-opened">
      <?= icon('lock-open') ?>
      Opened
    </span>
    <h1 style="margin-top:8px"><?= e($capsule['title']) ?></h1>
    <p class="subtitle">Sealed on <?= time_tag($capsule['created_at']) ?> · opened on <?= time_tag($capsule['opened_at']) ?></p>
    <div class="letter"><?= e($capsule['message']) ?></div>

<?php if ($capsule['is_public'] && current_user() !== null): ?>
    <?php
    $translationLanguages = [
        'en' => 'English',
        'ru' => 'Russian',
        'ro' => 'Romanian',
    ];
    $sourceLanguage = $sourceLanguage ?? 'en';
    $targetLanguage = $targetLanguage ?? 'ru';
    ?>

    <section class="translation-panel">
        <h2>Translate message</h2>
        <p class="subtitle">
            Read this capsule in your preferred language.
        </p>

        <form class="translation-form" method="post"
              action="/capsules/<?= $id ?>/translate">

            <?= csrf_field() ?>

            <div class="field">
                <label for="source">Source language</label>
                <select id="source" name="source">
                    <?php foreach ($translationLanguages as $code => $name): ?>
                        <option value="<?= e($code) ?>"
                            <?= $sourceLanguage === $code ? 'selected' : '' ?>>
                            <?= e($name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="target">Target language</label>
                <select id="target" name="target">
                    <?php foreach ($translationLanguages as $code => $name): ?>
                        <option value="<?= e($code) ?>"
                            <?= $targetLanguage === $code ? 'selected' : '' ?>>
                            <?= e($name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Translate
            </button>
        </form>

        <?php if (!empty($translation)): ?>
            <div class="translation-result">
                <h2>Translated message</h2>
                <p class="subtitle">
                    <?= e($translationLanguages[$targetLanguage]) ?>
                </p>
                <div class="letter"><?= e($translation) ?></div>
            </div>
        <?php endif; ?>

        <?php if (!empty($translationError)): ?>
            <div class="flash flash-error" role="alert">
                <?= e($translationError) ?>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php if ($hasFile && capsule_is_image($capsule)): ?>
    <img class="attachment-image" src="/capsules/<?= $id ?>/file" alt="Attachment: <?= e($capsule['file_name']) ?>">
<?php endif; ?>

<?php if ($hasFile || $isOwner): ?>
    <div class="actions">
<?php if ($hasFile): ?>
      <a class="btn btn-secondary" href="/capsules/<?= $id ?>/file?download=1">
        <?= icon('download') ?>
        Download <?= e($capsule['file_name']) ?>
      </a>
<?php endif; ?>
<?php if ($isOwner): ?>
      <?= render_template('partials/delete-form', ['id' => $id]) ?>
<?php endif; ?>
    </div>
<?php endif; ?>
  </article>
<?php endif; ?>
</div>