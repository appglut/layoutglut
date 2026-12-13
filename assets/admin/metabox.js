/* LayoutGlut — File Preview box on the product edit screen. */
(function ($) {
  'use strict';

  var cfg = window.layoutglutMetabox || { extensions: {}, i18n: {} };
  var $box = $('#layoutglut-files');
  if (!$box.length) return;

  var $rows = $box.find('.lg-mb-rows');
  var tmpl = $('#tmpl-layoutglut-row').html();
  var counter = Date.now();

  function refresh() {
    $box.find('.lg-mb-empty').prop('hidden', $rows.children().length > 0);
  }

  // Only the input of the chosen source carries the [ref] name, so one value is posted.
  function applySource($row) {
    var source = $row.find('.lg-source').val();
    var base = $row.find('.lg-source').attr('name').replace(/\[source\]$/, '');
    $row.attr('data-source', source);
    $row.find('.lg-ref').each(function () {
      var $el = $(this);
      $el.attr('name', $el.data('for') === source ? base + '[ref]' : '');
    });
  }

  function addRow(source, ref) {
    var $row = $(tmpl.replace(/__i__/g, String(counter++)));
    $rows.append($row);
    if (source) $row.find('.lg-source').val(source);
    if (ref) $row.find('.lg-ref[data-for="' + (source || 'download') + '"]').val(ref);
    applySource($row);
    refresh();
    return $row;
  }

  $box.on('click', '.lg-mb-add', function () {
    var $row = addRow();
    if ($row.find('.lg-source').val() === 'media') $row.find('.lg-choose').trigger('click');
  });

  $box.on('click', '.lg-mb-add-downloads', function () {
    var used = {};
    $rows.find('.lg-mb-row[data-source="download"] select.lg-ref').each(function () { used[$(this).val()] = true; });
    $(tmpl).find('select.lg-ref[data-for="download"] option').each(function () {
      var id = $(this).attr('value');
      if (!used[id]) addRow('download', id);
    });
  });

  $box.on('change', '.lg-source', function () { applySource($(this).closest('.lg-mb-row')); });

  $box.on('click', '.lg-remove', function () {
    $(this).closest('.lg-mb-row').remove();
    refresh();
  });

  $box.on('click', '.lg-choose', function (e) {
    e.preventDefault();
    var $row = $(this).closest('.lg-mb-row');
    var frame = wp.media({ title: cfg.i18n.choose, button: { text: cfg.i18n.use }, multiple: false });
    frame.on('select', function () {
      var att = frame.state().get('selection').first().toJSON();
      var ext = String(att.filename || att.url || '').split('?')[0].split('.').pop().toLowerCase();
      $row.find('.lg-ref[data-for="media"]').val(att.id);
      $row.find('.lg-media-name').text(att.filename || att.title || '');
      $row.find('.lg-row-notice.lg-js').remove();
      if (!cfg.extensions[ext]) {
        $row.find('.lg-col-file').append($('<p class="lg-row-notice lg-js">').text(cfg.i18n.unsupported));
      }
    });
    frame.open();
  });

  $rows.sortable({ handle: '.lg-handle', axis: 'y', placeholder: 'lg-sort-placeholder', forcePlaceholderSize: true });
  $rows.children().each(function () { applySource($(this)); });
  refresh();
})(jQuery);
