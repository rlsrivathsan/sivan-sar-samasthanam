import { defineCollection, z } from 'astro:content';
import { glob } from 'astro/loaders';

const duties = defineCollection({
	loader: glob({ pattern: '**/*.md', base: './src/content/duties' }),
	schema: z.object({
		title: z.string(),
		image: z.string(),
		items: z.array(z.string()),
	}),
});

export const collections = { duties };
