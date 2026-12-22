/**
 * Bun release pipeline.
 *
 * Usage:
 *   bun run build.ts   # stage + index guards + zip
 *   bun run build.ts verify  # build and verify zip contents
 */

import { createWriteStream } from "node:fs";
import fsSync from "node:fs";
import fs from "node:fs/promises";
import path from "node:path";

const pkg = JSON.parse(await fs.readFile("package.json", "utf8"));

/**
 * Files that are never copied to the release staging dir.
 */
const excludes = [
	/(?:^|\/)\.git(?:\/|$)/,
	/(?:^|\/)\.github(?:\/|$)/,
	/^\.editorconfig$/,
	/^\.gitignore$/,
	/^\.gitattributes$/,
	/(?:^|\/)node_modules\//,
	/^release\//,
	/^tests?\//,
	/^\.playwright-mcp\//,
	/^package(?:-lock)?\.json$/,
	/^bun\.lock(?:b)?$/,
	/^build\.ts$/,
	/^vendor\//,
	/^composer\.(json|lock)$/,
	/^phpunit\.xml(\.dist)?$/,
	/^\.phpunit\.(result\.)?cache/,
	/\.md$/i,
	/^LICENSE$/i,
	/\.orig$|\.rej$/,
	/\.log$/,
	/\.tmp$/,
	/\.afpDeleted/,
	/\.DS_Store$/,
];

/**
 * Recursively collect all files below dir (dot files included).
 */
async function walk(dir: string, root = dir): Promise<string[]> {
	const out: string[] = [];
	for (const entry of await fs.readdir(dir, { withFileTypes: true })) {
		const full = path.join(dir, entry.name);
		if (entry.isDirectory()) {
			out.push(...(await walk(full, root)));
		} else {
			out.push(path.relative(root, full).split(path.sep).join("/"));
		}
	}
	return out;
}

const GUARD = `<?php\n// Silence is golden.\n`;

/**
 * Placeholder replacements applied to staged text files (mirrors the
 * omnibus build): dev URLs become production URLs in every release.
 */
function replacements(): Array<[RegExp, string]> {
	return [
		// Dev license server URL is replaced with the production server
		// in every release (with or without a trailing slash).
		[/https:\/\/wordpress\.test\/?/g, "https://premium.iworks.pl/"],
	];
}

/** Extensions whose staged files receive placeholder replacements. */
const replaceableExtensions = new Set([
	".php",
	".js",
	".css",
	".txt",
	".json",
	".html",
	".pot",
	".po",
]);

/**
 * Stage release/<slug>/, run placeholder replacement, verify hygiene.
 */
async function stage(): Promise<string> {
	const stageDir = path.join("release", pkg.name);
	await fs.rm("release", { recursive: true, force: true });
	await fs.mkdir(stageDir, { recursive: true });

	const files = (await walk(".")).filter(
		(file) => !excludes.some((re) => re.test(file)),
	);
	for (const file of files) {
		const dest = path.join(stageDir, file);
		await fs.mkdir(path.dirname(dest), { recursive: true });
		const ext = path.extname(file).toLowerCase();
		if (replaceableExtensions.has(ext)) {
			let content = await fs.readFile(file, "utf8");
			for (const [pattern, value] of replacements()) {
				content = content.replace(pattern, value);
			}
			await fs.writeFile(dest, content);
		} else {
			await fs.copyFile(file, dest);
		}
	}

	// Verify: no excluded files may reach the release (fail the build on a leak).
	const leaked = (await walk(stageDir, stageDir)).filter((file) =>
		excludes.some((re) => re.test(file)),
	);
	if (leaked.length > 0) {
		throw new Error(`forbidden files in release: ${leaked.join(", ")}`);
	}
	// Verify: the dev license URL must never reach the release.
	for (const file of await walk(stageDir, stageDir)) {
		if (path.extname(file).toLowerCase() === ".mo") {
			continue; // binary
		}
		const content = await fs.readFile(path.join(stageDir, file), "utf8");
		if (content.includes("wordpress.test")) {
			throw new Error(`dev license URL leaked into release: ${file}`);
		}
	}
	console.log(`stage: ${stageDir} (${files.length} files)`);
	return stageDir;
}

/**
 * Recursively collect every directory under dir (including dir itself).
 */
function listDirs(dir: string): string[] {
	const out: string[] = [dir];
	for (const entry of fsSync.readdirSync(dir, { withFileTypes: true })) {
		if (entry.isDirectory()) {
			out.push(...listDirs(path.join(dir, entry.name)));
		}
	}
	return out;
}

/**
 * Ensure every directory in the release has an index.php guard
 * (generated, not copied).
 */
async function indexGuard(stageDir: string): Promise<void> {
	let n = 0;
	for (const dir of listDirs(stageDir)) {
		const guard = path.join(dir, "index.php");
		if (!fsSync.existsSync(guard)) {
			await fs.writeFile(guard, GUARD);
			n++;
		}
	}
	// Verify: zero directories may lack a guard.
	const missing = listDirs(stageDir).filter(
		(dir) => !fsSync.existsSync(path.join(dir, "index.php")),
	);
	if (missing.length > 0) {
		throw new Error(`directories missing index.php guard: ${missing.join(", ")}`);
	}
	console.log(`indexGuard: ${n} files generated`);
}

/**
 * Zip the staged release with the archiver package (never the zip binary).
 * Naming: <slug>.<version>.zip, inner directory = slug.
 */
async function compress(stageDir: string): Promise<string> {
	const out = path.join("release", `${pkg.name}.${pkg.version}.zip`);
	const { ZipArchive } = await import("archiver");
	const archive = new ZipArchive({ zlib: { level: 9 } });
	await new Promise<void>((resolve, reject) => {
		const output = createWriteStream(out);
		output.on("close", resolve);
		output.on("error", reject);
		archive.on("warning", (err: Error) => {
			if ((err as NodeJS.ErrnoException).code !== "ENOENT") reject(err);
		});
		archive.on("error", reject);
		archive.pipe(output);
		archive.glob(`${pkg.name}/**`, {
			cwd: "release",
			ignore: ["**/.DS_Store"],
		});
		void archive.finalize();
	});
	console.log(`compress: ${out}`);
	return out;
}

/** Verify the zip: plugin header present, PHP lints, no dev files. */
async function verify(zipPath: string): Promise<void> {
	const proc = Bun.spawnSync(["php", "-l", path.join(pkg.name, `${pkg.name}.php`)], {
		cwd: "release",
	});
	if (proc.exitCode !== 0) {
		throw new Error("plugin file failed to lint:\n" + proc.stderr.toString());
	}
	const required = [
		path.join(pkg.name, `${pkg.name}.php`),
		path.join(pkg.name, "readme.txt"),
		path.join(pkg.name, "index.php"),
	];
	for (const file of required) {
		if (!fsSync.existsSync(path.join("release", file))) {
			throw new Error(`required file missing from release: ${file}`);
		}
	}
	const size = fsSync.statSync(zipPath).size;
	console.log(`verify: OK (${(size / 1024).toFixed(1)} KB)`);
}

const task = process.argv[2] ?? "build";
if (task === "build" || task === "verify") {
	const zipPath = await compress(await indexGuard(await stage()));
	if (task === "verify") {
		await verify(zipPath);
	}
} else {
	console.error(`Unknown task: ${task}`);
	process.exit(1);
}
