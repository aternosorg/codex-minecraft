# Upgrade guide

Classes that were renamed or moved, by release.
Replace the old fully qualified class names with the new ones.

## 8.0.0: own problems for NeoForge

NeoForge logs no longer use the problem classes of Forge.
The old classes still exist and are used for Forge logs, so this only matters for code that looks for them in the analysis of NeoForge logs.

| Class in NeoForge logs before | Class in NeoForge logs now |
|---|---|
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeClientOnlyModProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeClientOnlyModProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeMixinApplyProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeMixinApplyProblem` |

## 7.0.0: outliers and software-neutral folders

| Old class | New class |
|---|---|
| `Aternos\Codex\Minecraft\Analysis\Information\Bedrock\BedrockVersionInformationInterface` | `Aternos\Codex\Minecraft\Analysis\Information\Pocketmine\BedrockVersionInformationInterface` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Folia\FoliaProblem` | removed |
| `Aternos\Codex\Minecraft\Analysis\Solution\CommandRunSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\General\CommandRunSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\DoNothingSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\General\DoNothingSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Forge\ModInstallDifferentVersionSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallDifferentVersionSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Forge\ModInstallSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Forge\ModRemoveSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModRemoveSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Forge\ModSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\UpdateJavaSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\General\JavaUpdateSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\ModMemoryUsageSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModMemoryUsageSolution` |
| `Aternos\Codex\Minecraft\Log\Minecraft\BungeeCord\Waterfall\WaterFallProxyLog` | `Aternos\Codex\Minecraft\Log\Waterfall\WaterfallProxyLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Folia\FoliaCrashReport` | `Aternos\Codex\Minecraft\Log\Folia\FoliaCrashReportLog` |
| `Aternos\Codex\Minecraft\Parser\ForgeParser` | `Aternos\Codex\Minecraft\Parser\ModLoaderParser` |

## 7.0.0: crash report classes

| Old class | New class |
|---|---|
| `Aternos\Codex\Minecraft\Analyser\Report\CrashReport\FabricCrashReportAnalyser` | `Aternos\Codex\Minecraft\Analyser\FabricCrashReportAnalyser` |
| `Aternos\Codex\Minecraft\Analyser\Report\CrashReport\ForgeCrashReportAnalyser` | `Aternos\Codex\Minecraft\Analyser\ForgeCrashReportAnalyser` |
| `Aternos\Codex\Minecraft\Analyser\Report\CrashReport\MinecraftCrashReportAnalyser` | `Aternos\Codex\Minecraft\Analyser\VanillaCrashReportAnalyser` |
| `Aternos\Codex\Minecraft\Analyser\Report\CrashReport\NeoForgeCrashReportAnalyser` | `Aternos\Codex\Minecraft\Analyser\NeoForgeCrashReportAnalyser` |
| `Aternos\Codex\Minecraft\Analyser\Report\CrashReport\PaperCrashReportAnalyser` | `Aternos\Codex\Minecraft\Analyser\PaperCrashReportAnalyser` |
| `Aternos\Codex\Minecraft\Analyser\Report\CrashReport\QuiltCrashReportAnalyser` | `Aternos\Codex\Minecraft\Analyser\QuiltCrashReportAnalyser` |
| `Aternos\Codex\Minecraft\Analyser\Report\MinecraftReportAnalyser` | `Aternos\Codex\Minecraft\Analyser\VanillaReportAnalyser` |
| `Aternos\Codex\Minecraft\Analyser\Report\NetworkProtocolErrorReport\MinecraftNetworkProtocolErrorReportAnalyser` | `Aternos\Codex\Minecraft\Analyser\VanillaNetworkProtocolErrorReportAnalyser` |
| `Aternos\Codex\Minecraft\Analysis\Information\CrashReport\JavaVersionInformation` | `Aternos\Codex\Minecraft\Analysis\Information\Vanilla\VanillaReportJavaVersionInformation` |
| `Aternos\Codex\Minecraft\Analysis\Information\CrashReport\VanillaVersionInformation` | `Aternos\Codex\Minecraft\Analysis\Information\Vanilla\VanillaReportVersionInformation` |
| `Aternos\Codex\Minecraft\Analysis\Information\Fabric\CrashReport\FabricVersionInformation` | `Aternos\Codex\Minecraft\Analysis\Information\Fabric\FabricCrashReportVersionInformation` |
| `Aternos\Codex\Minecraft\Analysis\Information\Forge\CrashReport\ForgeVersionInformation` | `Aternos\Codex\Minecraft\Analysis\Information\Forge\ForgeCrashReportVersionInformation` |
| `Aternos\Codex\Minecraft\Analysis\Problem\CrashReport\CrashReportProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaCrashReportProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\CrashReport\TickingBlockEntityProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaCrashReportTickingBlockEntityProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\CrashReport\TickingEntityProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaCrashReportTickingEntityProblem` |
| `Aternos\Codex\Minecraft\Analysis\Solution\CrashReport\CrashReportSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaCrashReportSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\CrashReport\RemoveBlockEntitySolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaCrashReportBlockEntityRemoveSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\CrashReport\RemoveEntitySolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaCrashReportEntityRemoveSolution` |

## 7.0.0: log classes in one namespace per software

The log classes no longer mirror the inheritance tree in their namespace, and the
`Log\Minecraft` level was removed. Every software now has its own namespace directly
below `Aternos\Codex\Minecraft\Log`. Class names did not change, only namespaces.

| Old namespace | New namespace |
|---|---|
| `Log\Minecraft` (`MinecraftLog`) | `Log` |
| `Log\Minecraft\Vanilla` | `Log\Vanilla` |
| `Log\Minecraft\Vanilla\Bukkit` | `Log\Bukkit` |
| `Log\Minecraft\Vanilla\Bukkit\{CraftBukkit,Folia,Glowstone,Paper,Purpur,Spigot}` | `Log\{CraftBukkit,Folia,Glowstone,Paper,Purpur,Spigot}` |
| `Log\Minecraft\Vanilla\{Fabric,Forge,NeoForge,Quilt}` | `Log\{Fabric,Forge,NeoForge,Quilt}` |
| `Log\Minecraft\Vanilla\Forge\{Arclight,Magma,Mohist}` | `Log\{Arclight,Magma,Mohist}` |
| `Log\Minecraft\BungeeCord` | `Log\BungeeCord` |
| `Log\Minecraft\BungeeCord\Waterfall` | `Log\Waterfall` |
| `Log\Minecraft\{Bedrock,CustomSkinLoader,Geyser,MinecraftLauncher,Pocketmine,PrismLauncher,Velocity}` | `Log\{Bedrock,CustomSkinLoader,Geyser,MinecraftLauncher,Pocketmine,PrismLauncher,Velocity}` |

`Log\Entry` and the interfaces in `Log\Type` did not move.

`WaterFallProxyLog` and `FoliaCrashReport` were also renamed and are listed in the outliers section above.

All namespaces are relative to `Aternos\Codex\Minecraft`. Full list of moved classes:

<details>
<summary>Old → new class names</summary>

| Old class | New class |
|---|---|
| `Aternos\Codex\Minecraft\Log\Minecraft\Bedrock\BedrockContentLog` | `Aternos\Codex\Minecraft\Log\Bedrock\BedrockContentLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Bedrock\BedrockLog` | `Aternos\Codex\Minecraft\Log\Bedrock\BedrockLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Bedrock\BedrockServerLog` | `Aternos\Codex\Minecraft\Log\Bedrock\BedrockServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\BungeeCord\BungeeCordLog` | `Aternos\Codex\Minecraft\Log\BungeeCord\BungeeCordLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\BungeeCord\BungeeCordProxyLog` | `Aternos\Codex\Minecraft\Log\BungeeCord\BungeeCordProxyLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\BungeeCord\Waterfall\WaterfallLog` | `Aternos\Codex\Minecraft\Log\Waterfall\WaterfallLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\CustomSkinLoader\CustomSkinLoaderClientLog` | `Aternos\Codex\Minecraft\Log\CustomSkinLoader\CustomSkinLoaderClientLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\CustomSkinLoader\CustomSkinLoaderLog` | `Aternos\Codex\Minecraft\Log\CustomSkinLoader\CustomSkinLoaderLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Geyser\GeyserLog` | `Aternos\Codex\Minecraft\Log\Geyser\GeyserLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Geyser\GeyserProxyLog` | `Aternos\Codex\Minecraft\Log\Geyser\GeyserProxyLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\MinecraftLauncher\MinecraftLauncherClientLog` | `Aternos\Codex\Minecraft\Log\MinecraftLauncher\MinecraftLauncherClientLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\MinecraftLauncher\MinecraftLauncherLog` | `Aternos\Codex\Minecraft\Log\MinecraftLauncher\MinecraftLauncherLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\MinecraftLog` | `Aternos\Codex\Minecraft\Log\MinecraftLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Pocketmine\PocketmineLog` | `Aternos\Codex\Minecraft\Log\Pocketmine\PocketmineLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Pocketmine\PocketmineServerLog` | `Aternos\Codex\Minecraft\Log\Pocketmine\PocketmineServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\PrismLauncher\PrismLauncherClientLog` | `Aternos\Codex\Minecraft\Log\PrismLauncher\PrismLauncherClientLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\PrismLauncher\PrismLauncherLog` | `Aternos\Codex\Minecraft\Log\PrismLauncher\PrismLauncherLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\BukkitLog` | `Aternos\Codex\Minecraft\Log\Bukkit\BukkitLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\CraftBukkit\CraftBukkitLog` | `Aternos\Codex\Minecraft\Log\CraftBukkit\CraftBukkitLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\CraftBukkit\CraftBukkitServerLog` | `Aternos\Codex\Minecraft\Log\CraftBukkit\CraftBukkitServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\CraftBukkit\OldCraftBukkitLog` | `Aternos\Codex\Minecraft\Log\CraftBukkit\OldCraftBukkitLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\CraftBukkit\OldCraftBukkitServerLog` | `Aternos\Codex\Minecraft\Log\CraftBukkit\OldCraftBukkitServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Folia\FoliaLog` | `Aternos\Codex\Minecraft\Log\Folia\FoliaLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Folia\FoliaServerLog` | `Aternos\Codex\Minecraft\Log\Folia\FoliaServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Glowstone\GlowstoneLog` | `Aternos\Codex\Minecraft\Log\Glowstone\GlowstoneLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Glowstone\GlowstoneServerLog` | `Aternos\Codex\Minecraft\Log\Glowstone\GlowstoneServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Paper\PaperCrashReportLog` | `Aternos\Codex\Minecraft\Log\Paper\PaperCrashReportLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Paper\PaperLog` | `Aternos\Codex\Minecraft\Log\Paper\PaperLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Paper\PaperServerLog` | `Aternos\Codex\Minecraft\Log\Paper\PaperServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Purpur\PurpurCrashReportLog` | `Aternos\Codex\Minecraft\Log\Purpur\PurpurCrashReportLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Purpur\PurpurLog` | `Aternos\Codex\Minecraft\Log\Purpur\PurpurLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Purpur\PurpurServerLog` | `Aternos\Codex\Minecraft\Log\Purpur\PurpurServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Spigot\OldSpigotLog` | `Aternos\Codex\Minecraft\Log\Spigot\OldSpigotLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Spigot\OldSpigotServerLog` | `Aternos\Codex\Minecraft\Log\Spigot\OldSpigotServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Spigot\SpigotCrashReportLog` | `Aternos\Codex\Minecraft\Log\Spigot\SpigotCrashReportLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Spigot\SpigotLog` | `Aternos\Codex\Minecraft\Log\Spigot\SpigotLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\Spigot\SpigotServerLog` | `Aternos\Codex\Minecraft\Log\Spigot\SpigotServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Bukkit\VersionLineDetectorTrait` | `Aternos\Codex\Minecraft\Log\Bukkit\VersionLineDetectorTrait` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Fabric\FabricClientLog` | `Aternos\Codex\Minecraft\Log\Fabric\FabricClientLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Fabric\FabricCrashReportLog` | `Aternos\Codex\Minecraft\Log\Fabric\FabricCrashReportLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Fabric\FabricLog` | `Aternos\Codex\Minecraft\Log\Fabric\FabricLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Fabric\FabricServerLog` | `Aternos\Codex\Minecraft\Log\Fabric\FabricServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Forge\Arclight\ArclightCrashReportLog` | `Aternos\Codex\Minecraft\Log\Arclight\ArclightCrashReportLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Forge\Arclight\ArclightLog` | `Aternos\Codex\Minecraft\Log\Arclight\ArclightLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Forge\Arclight\ArclightServerLog` | `Aternos\Codex\Minecraft\Log\Arclight\ArclightServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Forge\ForgeClientLog` | `Aternos\Codex\Minecraft\Log\Forge\ForgeClientLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Forge\ForgeCrashReportLog` | `Aternos\Codex\Minecraft\Log\Forge\ForgeCrashReportLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Forge\ForgeLog` | `Aternos\Codex\Minecraft\Log\Forge\ForgeLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Forge\ForgeServerLog` | `Aternos\Codex\Minecraft\Log\Forge\ForgeServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Forge\Magma\MagmaLog` | `Aternos\Codex\Minecraft\Log\Magma\MagmaLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Forge\Magma\MagmaServerLog` | `Aternos\Codex\Minecraft\Log\Magma\MagmaServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Forge\Mohist\MohistCrashReportLog` | `Aternos\Codex\Minecraft\Log\Mohist\MohistCrashReportLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Forge\Mohist\MohistLog` | `Aternos\Codex\Minecraft\Log\Mohist\MohistLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Forge\Mohist\MohistServerLog` | `Aternos\Codex\Minecraft\Log\Mohist\MohistServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\NeoForge\NeoForgeClientLog` | `Aternos\Codex\Minecraft\Log\NeoForge\NeoForgeClientLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\NeoForge\NeoForgeCrashReportLog` | `Aternos\Codex\Minecraft\Log\NeoForge\NeoForgeCrashReportLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\NeoForge\NeoForgeLog` | `Aternos\Codex\Minecraft\Log\NeoForge\NeoForgeLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\NeoForge\NeoForgeServerLog` | `Aternos\Codex\Minecraft\Log\NeoForge\NeoForgeServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\OldVanillaLog` | `Aternos\Codex\Minecraft\Log\Vanilla\OldVanillaLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\OldVanillaServerLog` | `Aternos\Codex\Minecraft\Log\Vanilla\OldVanillaServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Quilt\QuiltClientLog` | `Aternos\Codex\Minecraft\Log\Quilt\QuiltClientLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Quilt\QuiltCrashReportLog` | `Aternos\Codex\Minecraft\Log\Quilt\QuiltCrashReportLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Quilt\QuiltLog` | `Aternos\Codex\Minecraft\Log\Quilt\QuiltLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\Quilt\QuiltServerLog` | `Aternos\Codex\Minecraft\Log\Quilt\QuiltServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\VanillaClientLog` | `Aternos\Codex\Minecraft\Log\Vanilla\VanillaClientLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\VanillaCrashReportLog` | `Aternos\Codex\Minecraft\Log\Vanilla\VanillaCrashReportLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\VanillaCrashReportTrait` | `Aternos\Codex\Minecraft\Log\Vanilla\VanillaCrashReportTrait` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\VanillaLog` | `Aternos\Codex\Minecraft\Log\Vanilla\VanillaLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\VanillaNetworkProtocolErrorReportLog` | `Aternos\Codex\Minecraft\Log\Vanilla\VanillaNetworkProtocolErrorReportLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\VanillaNetworkProtocolErrorReportTrait` | `Aternos\Codex\Minecraft\Log\Vanilla\VanillaNetworkProtocolErrorReportTrait` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\VanillaReportLog` | `Aternos\Codex\Minecraft\Log\Vanilla\VanillaReportLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\VanillaReportTrait` | `Aternos\Codex\Minecraft\Log\Vanilla\VanillaReportTrait` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Vanilla\VanillaServerLog` | `Aternos\Codex\Minecraft\Log\Vanilla\VanillaServerLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Velocity\VelocityLog` | `Aternos\Codex\Minecraft\Log\Velocity\VelocityLog` |
| `Aternos\Codex\Minecraft\Log\Minecraft\Velocity\VelocityProxyLog` | `Aternos\Codex\Minecraft\Log\Velocity\VelocityProxyLog` |

</details>

## 7.0.0: software prefix and word order in problems and solutions

Every class in `Analysis\Problem\<Software>` and `Analysis\Solution\<Software>` now starts with the name of its software, like the classes that already had it.
Names follow the order subject, then action (`EntityRemove`, `MotdChange`), and acronyms are written like words (`Ptr`, `Db`, `Motd`).
The folders `Analysis\Problem\Bukkit\Plugin` and `Analysis\Solution\Bukkit\Plugin` were merged into `Bukkit`.
Translation keys did not change.

<details>
<summary>Old → new class names</summary>

| Old class | New class |
|---|---|
| `Aternos\Codex\Minecraft\Analysis\Problem\Bedrock\BedrockDBStorageChainProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bedrock\BedrockDbStorageChainProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\AmbiguousPluginNameProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitAmbiguousPluginNameProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\ChunkLoadExceptionProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitChunkLoadExceptionProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\DefaultWorldProviderProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitDefaultWorldProviderProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\EnumCompatibilityModeProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitEnumCompatibilityModeProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\HelpYmlInvalidProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitHelpYmlInvalidProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\LegacyPluginConversionProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitLegacyPluginConversionProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\LegacyPluginProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitLegacyPluginProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\MapRendererProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitMapRendererProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\PermissionsFileProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPermissionsFileProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\PluginCommandExceptionProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginCommandExceptionProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\PluginDependenciesProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginDependenciesProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\PluginDependencyProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginDependencyProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\PluginDisablingProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginDisablingProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\PluginEnablingProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginEnablingProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\PluginFileProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginFileProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\PluginLoadProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginLoadProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\PluginOutOfMemoryErrorProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginOutOfMemoryErrorProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\PluginProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\PluginRuntimeProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginRuntimeProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\Plugin\AuthMeShutdownProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginAuthMeShutdownProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\Plugin\MultiverseLoadProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginMultiverseLoadProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\Plugin\PermissionsExConfigProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginPermissionsExConfigProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\Plugin\SpecificPluginProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitSpecificPluginProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\UnsupportedApiVersionProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitUnsupportedApiVersionProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\UnsupportedClassVersionProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitUnsupportedClassVersionProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\WatchdogProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitWatchdogProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\WorldDuplicateProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitWorldDuplicateProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricDuplicateModProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricModDuplicateProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Folia\PluginRegionalTickingProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Folia\FoliaPluginRegionalTickingProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ClientOnlyModProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeClientOnlyModProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\FmlConfirmProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeFmlConfirmProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\HybridOutOfMemoryErrorProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeHybridOutOfMemoryErrorProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\LanguageProviderVersionProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeLanguageProviderVersionProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\MissingDatapackModProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeMissingDatapackModProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\MixinApplyProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeMixinApplyProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ModDependencyProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModDependencyProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ModDuplicateProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModDuplicateProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ModExceptionProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModExceptionProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ModFatalProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModFatalProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ModProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ModWrongMinecraftVersionProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModWrongMinecraftVersionProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\MultipleModulesExportProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeMultipleModulesExportProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\PTRLibDependencyProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgePtrLibDependencyProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\UndefinedModDependencyProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeUndefinedModDependencyProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\WorldMissingModProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeWorldMissingModProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Forge\WorldModVersionProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeWorldModVersionProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\AmbiguousProvidedNameProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperAmbiguousProvidedNameProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\ApiVersionLowerThanAllowedProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperApiVersionLowerThanAllowedProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\CacheDirInvalidProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperCacheDirInvalidProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\CircularPluginDependencyProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperCircularPluginDependencyProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\ConfigNotWritableProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperConfigNotWritableProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\ConfigurationParseProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperConfigurationParseProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\EventListenerMissingClassProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperEventListenerMissingClassProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\InvalidEnumValueProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperInvalidEnumValueProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\InvalidEventHandlerSignatureProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperInvalidEventHandlerSignatureProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\MainThreadCheckProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperMainThreadCheckProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\MisconfiguredUpdateDirectoryProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperMisconfiguredUpdateDirectoryProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\NewerConfigVersionProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperNewerConfigVersionProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PluginBootstrapperProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperPluginBootstrapperProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PluginDataFolderProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperPluginDataFolderProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PluginUpdateProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperPluginUpdateProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PluginWithoutDescriptorProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperPluginWithoutDescriptorProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\RestrictedPluginNameProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperRestrictedPluginNameProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\ServerJarInPluginFolderProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperServerJarInPluginFolderProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\UnregisteredClassLoaderProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperUnregisteredClassLoaderProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\VelocitySecretMissingProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperVelocitySecretMissingProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\VersionDowngradeProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperVersionDowngradeProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Paper\WorldDefaultsMissingProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperWorldDefaultsMissingProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Pocketmine\PluginDependencyProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Pocketmine\PocketminePluginDependencyProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Pocketmine\PluginIncompatibleProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Pocketmine\PocketminePluginIncompatibleProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Pocketmine\PluginProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Pocketmine\PocketminePluginProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Pocketmine\PluginRuntimeProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Pocketmine\PocketminePluginRuntimeProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\AquaticWorldOnOlderVersionProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaAquaticWorldOnOlderVersionProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\AuthServerProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaAuthServerProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\CodeOfConductFolderMissingProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaCodeOfConductFolderMissingProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\DatapackParsingProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaDatapackParsingProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\MalformedEncodingProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaMalformedEncodingProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\ModOutOfMemoryErrorProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaModOutOfMemoryErrorProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\OldPlayerDirectoryProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOldPlayerDirectoryProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\OutOfMemoryErrorProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\OverworldSettingsMissingProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOverworldSettingsMissingProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\ServerIconInvalidProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaServerIconInvalidProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\TickingBlockEntityProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaTickingBlockEntityProblem` |
| `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\WorldDataCorruptedProblem` | `Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaWorldDataCorruptedProblem` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bedrock\DisableAllowlistSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bedrock\BedrockAllowlistDisableSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bedrock\DisableWhitelistSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bedrock\BedrockWhitelistDisableSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bedrock\EnableAuthenticationSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bedrock\BedrockAuthenticationEnableSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\PermissionRemoveSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPermissionRemoveSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\PluginConfigureSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginConfigureSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\PluginInstallDifferentVersionSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginInstallDifferentVersionSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\PluginInstallSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginInstallSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\PluginMemoryUsageSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginMemoryUsageSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\PluginRemoveSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginRemoveSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\PluginSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\PluginWithClassInstallDifferentVersionSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginWithClassInstallDifferentVersionSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\PluginWithClassRemoveSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginWithClassRemoveSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\PluginWithClassSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginWithClassSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\Plugin\AuthMeShutdownSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginAuthMeShutdownSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\ServerInstallDifferentVersionSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitServerInstallDifferentVersionSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\WatchdogThreadDumpSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitWatchdogThreadDumpSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Folia\InstallNonRegionalTickingSoftwareSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Folia\FoliaNonRegionalTickingSoftwareInstallSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\General\UpdateJavaSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\General\JavaUpdateSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Paper\ChangeMinimumAllowedApiVersionSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Paper\PaperMinimumAllowedApiVersionChangeSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Paper\ConfigurationSyntaxFixSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Paper\PaperConfigurationSyntaxFixSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Paper\PaperCheckPermissionsSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Paper\PaperPermissionsCheckSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Paper\UseValidEnumValueSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Paper\PaperEnumValueFixSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Paper\VelocitySecretSetSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Paper\PaperVelocitySecretSetSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Paper\VersionDowngradeSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Paper\PaperVersionDowngradeSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Paper\WorldDefaultsRestoreSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Paper\PaperWorldDefaultsRestoreSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Pocketmine\PluginInstallDifferentVersionSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Pocketmine\PocketminePluginInstallDifferentVersionSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Pocketmine\PluginInstallSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Pocketmine\PocketminePluginInstallSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Pocketmine\PluginRemoveSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Pocketmine\PocketminePluginRemoveSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Pocketmine\PluginSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Pocketmine\PocketminePluginSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\AquaticVersionInstallSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaAquaticVersionInstallSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\AuthServerSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaAuthServerSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\BlockRemoveSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaBlockRemoveSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\ChangeMOTDSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaMotdChangeSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\ChunkRemoveSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaChunkRemoveSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\GenerateNewWorldSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaWorldGenerateSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\IncreaseMemorySolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaMemoryIncreaseSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaCrashReportRemoveBlockEntitySolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaCrashReportBlockEntityRemoveSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaCrashReportRemoveEntitySolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaCrashReportEntityRemoveSolution` |
| `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\WorldRepairSolution` | `Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaWorldRepairSolution` |

</details>
