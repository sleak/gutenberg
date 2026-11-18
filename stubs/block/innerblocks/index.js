import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './editor';
import save from './save';

registerBlockType(metadata.name, {
    edit: Edit,
    save,
});
