#!/bin/sh
jfiles=$(find . -type f -iname '*'.jpg)
pfiles=$(find . -type f -iname '*'.png)
# jpg convert
for jfile in $jfiles
do
    if [ ! -e $jfile".webp" ]; then
        echo $jfile
        cwebp -q 75 -metadata icc -sharp_yuv -o $jfile".webp" $jfile
    else
        echo $jfile".webp is exist"
    fi
done
# png convert
for pfile in $pfiles
do
    if [ ! -e $pfile".webp" ]; then
        echo $pfile
        cwebp -lossless -metadata icc -o $pfile".webp" $pfile
    else
        echo $pfile".webp is exist"
    fi
done
