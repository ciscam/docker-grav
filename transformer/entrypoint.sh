#!/usr/bin/env bash

mkdir -p build

while true; do
    # copy and build if rclone sync differs from copy
    diff -rq src/ src-local/
    if [ $? -ne 0 ]; then
        echo "Changes downloaded, building..."
        rm -r src-local/*
        cp -r src/* src-local/
        rm -r build/*
        python transform.py
        if [ -d src-local/images ]; then
            rm -r build/images
            cp -r src-local/images build/
        fi
    fi
    # build if build is empty but copy is not
    if [ -z "$(ls -A build)" -a -n "$(ls -n src-local)" ]; then
        echo "Not initialized, building..."
        python transform.py
        if [ -d src-local/images ]; then
            rm -r build/images
            cp -r src-local/images build/
        fi
    fi
    # copy build if differs from dst
    diff -rq build/ dst/
    if [ $? -ne 0 ]; then
        echo "New build detected, syncing..."
        rm -r dst/*
        cp -r build/* dst/
    fi
    sleep 5
done