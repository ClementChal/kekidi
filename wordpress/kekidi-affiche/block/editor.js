(() => {
  const {createElement: el} = wp.element;
  const {MediaUpload, MediaUploadCheck, useBlockProps} = wp.blockEditor;
  const {Button, Placeholder} = wp.components;
  const {PluginDocumentSettingPanel} = wp.editor;
  const {useEntityProp} = wp.coreData;
  const {useSelect} = wp.data;
  const types = ['application/pdf', 'image/png', 'image/jpeg'];
  const key = '_kekidi_poster_id';

  function PosterField() {
    const [meta, setMeta] = useEntityProp('postType', 'post', 'meta');
    const id = meta?.[key] || 0;
    const media = useSelect(select => id ? select('core').getMedia(id) : null, [id]);
    const setPoster = attachment => setMeta({...meta, [key]: attachment});

    return el(PluginDocumentSettingPanel, {name: 'poster', title: 'Affiche à télécharger'},
      el('p', {}, 'Choisissez un PDF, un PNG ou un JPEG destiné à être public.'),
      id > 0 && el('p', {}, media?.media_details?.file?.split('/').pop() || media?.slug || 'Affiche associée'),
      el(MediaUploadCheck, {},
        el(MediaUpload, {
          allowedTypes: types,
          value: id || undefined,
          onSelect: file => setPoster(file.id),
          render: ({open}) => el(Button, {variant: 'secondary', onClick: open}, id ? 'Remplacer l’affiche' : 'Choisir un fichier'),
        }),
      ),
      id > 0 && el(Button, {variant: 'tertiary', isDestructive: true, onClick: () => setPoster(0)}, 'Retirer l’affiche'),
    );
  }

  wp.plugins.registerPlugin('kekidi-affiche', {
    render() {
      const postType = useSelect(select => select('core/editor').getCurrentPostType(), []);
      return postType === 'post' ? el(PosterField) : null;
    },
  });

  wp.blocks.registerBlockType('kekidi/poster-download', {
    edit() {
      return el('div', useBlockProps(), el(Placeholder, {label: 'Téléchargement de l’affiche'}, 'Le lien s’affiche si un fichier est associé à l’article.'));
    },
    save: () => null,
  });
})();
