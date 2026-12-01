import Encore from '@symfony/webpack-encore';

if (!Encore.isRuntimeEnvironmentConfigured()) {
    Encore.configureRuntimeEnvironment(process.env.NODE_ENV || 'dev');
}

Encore
    .setOutputPath('./src/Resources/public/')
    .setPublicPath('/bundles/template/')
    .setManifestKeyPrefix('bundles/template')

    .cleanupOutputBeforeBuild()
    .enableSassLoader(function(sassOptions) {}, {
        resolveUrlLoader: false
    })
    .enablePostCssLoader()
    .enableSourceMaps(!Encore.isProduction())
    .enableVersioning(Encore.isProduction())
    .configureCssMinimizerPlugin((options, MinimizerPlugin) => {
        options.minify = MinimizerPlugin.cssnanoMinify;
    })
    .disableSingleRuntimeChunk()
    // jQuery 4 is an ES module; provide its default export, not the namespace
    .autoProvideVariables({
        $: ['jquery', 'default'],
        jQuery: ['jquery', 'default'],
        'window.jQuery': ['jquery', 'default'],
    })

    .configureBabel((config) => {
        config.plugins.push(['babel-plugin-polyfill-corejs3', {
            method: 'usage-global',
            version: '3.51',
        }]);
    })
    .addEntry('app', './assets/js/app.js')
    .addEntry('navbar', './assets/js/navbar-fit.js')
    .addStyleEntry('webfont', './assets/css/webfont.scss')
    .copyFiles({
        from: './assets/images',
        to: 'images/[path][name].[hash:8].[ext]'
    })
    .copyFiles({
        from: './node_modules/@typo3/icons/dist',
        pattern: /\.(svg|json)$/,
        to: 'icons/[path][name].[hash:8].[ext]'
    })
;

const config = await Encore.getWebpackConfig();
// Lazily loaded chunks must not share the chunk registry with the webpack runtime of the consuming application
config.output.uniqueName = 'symfony_template_bundle';

export default config;
