const Encore = require('@symfony/webpack-encore');
const path = require("node:path");
const { DefinePlugin } = require('webpack');

// Manually configure the runtime environment if not already configured yet by the "encore" command.
// It's useful when you use tools that rely on webpack.config.js file.
if (!Encore.isRuntimeEnvironmentConfigured()) {
    Encore.configureRuntimeEnvironment(process.env.NODE_ENV || 'dev');
}
let assetDir = path.resolve(__dirname, 'assets');

Encore
    // directory where compiled assets will be stored
    .setOutputPath('public/build/')
    // public path used by the web server to access the output path
    .setPublicPath('/build')

    // Add DefinePlugin with Vue Feature Flags
    .addPlugin(new DefinePlugin({
        __VUE_OPTIONS_API__: JSON.stringify(false), // Disable Options API
        __VUE_PROD_DEVTOOLS__: JSON.stringify(false), // Disable Vue Devtools in production
        __VUE_PROD_HYDRATION_MISMATCH_DETAILS__: JSON.stringify(false), // Disable SSR hydration mismatch details
    }))
    /*
     * ENTRY CONFIG
     *
     * Each entry will result in one JavaScript file (e.g. app.js)
     * and one CSS file (e.g. app.css) if your JavaScript imports CSS.
     */
    .addEntry('app',  './assets/app.ts')

    // Enable Vue Loader
    .enableVueLoader()

    // Enables Sass/SCSS Support
    .enableSassLoader()

    // Setup other optional features
    .enablePostCssLoader()


    // When enabled, Webpack "splits" your files into smaller pieces for greater optimization.
    .splitEntryChunks()

    // will require an extra script tag for runtime.js
    // but, you probably want this, unless you're building a single-page app
    .enableSingleRuntimeChunk()

    /*
     * FEATURE CONFIG
     *
     * Enable & configure other features below. For a full
     * list of features, see:
     * https://symfony.com/doc/current/frontend.html#adding-more-features
     */
    .cleanupOutputBeforeBuild()

    // Displays build status system notifications to the user
    // .enableBuildNotifications()

    .enableSourceMaps(!Encore.isProduction())
    // enables hashed filenames (e.g. app.abc123.css)
    .enableVersioning(Encore.isProduction())

    // configure Babel
    // .configureBabel((config) => {
    //     config.plugins.push('@babel/a-babel-plugin');
    // })

    // enables and configure @babel/preset-env polyfills
    .configureBabelPresetEnv((config) => {
        config.useBuiltIns = 'usage';
        config.corejs = '3.38';
    })

    // enables Sass/SCSS support
    .enableSassLoader(options => {
        options.sassOptions = {sourceMap: true};
    }, {resolveUrlLoader: false})




    // uncomment if you use TypeScript
    .enableTypeScriptLoader(function (tsConfig){
        tsConfig.appendTsSuffixTo = [/\.vue$/];
        tsConfig.appendTsxSuffixTo = [/\.vue$/];
    })



    // uncomment if you're having problems with a jQuery plugin
    .autoProvidejQuery()
;



module.exports = Encore.getWebpackConfig();
