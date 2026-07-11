const path = require('path');
const webpack = require('webpack');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');
const FixStyleOnlyEntries = require("webpack-fix-style-only-entries");
const { VueLoaderPlugin } = require('vue-loader');

module.exports = (env, argv) => ({
  mode: argv.mode,
  entry: {
    front_page: './resources/scss/front_page.scss',
    front_page_js: './resources/js/front_page.js',
   

    //お知らせトップ
    archive_news: './resources/scss/archive_news.scss',
    archive_news_js: './resources/js/archive_news.js',

       //お知らせトップ
    single_news: './resources/scss/single_news.scss',
    single_news_js: './resources/js/single_news.js',

    //共通
    no_page: './resources/scss/404.scss',
    no_page_js: './resources/js/404.js',


   

  },

  output: {
    filename: '[name].js',
    path: path.join(__dirname, 'js')
  },

  module: {
    rules: [
      {
        test: /\.scss/,
        use: [
          {
            loader: MiniCssExtractPlugin.loader,
          },
          {
            loader: "css-loader",
            options: {
              url: true,
              sourceMap: argv.mode === 'development',
              importLoaders: 2 // postcss-loader, sass-loader
            }
          },
          {
            loader: "postcss-loader",
            options: {
              sourceMap: argv.mode === 'development',
              postcssOptions: {
                plugins: [
                  require('autoprefixer')
                ],
              },
            },
          },
          {
            loader: "sass-loader",
            options: {
              sourceMap: argv.mode === 'development'
            }
          },
        ]
      },
      {
        test: /\.vue$/,
        loader: "vue-loader"
      },
      {
        test: /\.js$/,
        loader: "babel-loader",
        options: {
          presets: [
            '@babel/preset-env',
          ],
        },
      },
      // {
      //   test: /\.(gif|png|jpg|eot|wof|woff|woff2|ttf|svg)$/,
      //   loader: "url-loader"
      // },
      {
        test: /\.(gif|png|jpg|eot|wof|woff|woff2|ttf|svg)$/,
        type: "asset/resource",
      }
    ],
  },

  resolve: {
    alias: {
      vue$: "vue/dist/vue.esm.js",
    },
    extensions: ["*", ".js", ".vue", ".json"],
  },

  plugins: [
    new VueLoaderPlugin(),
    new webpack.ProvidePlugin({
      $: 'jquery',
      jQuery: 'jquery',
      'window.jQuery': 'jquery'
    }),
    new MiniCssExtractPlugin({
      filename: '../css/[name].css',
    }),
    new FixStyleOnlyEntries(),
  ],

  target: ['web', 'es5'],

  performance: {
    hints: false
  }
});
